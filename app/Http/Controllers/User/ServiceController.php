<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\AdminPaymentNotification;
use App\Models\CustomSupport;
use App\Models\UserItrDocument;
use App\Models\UserRegistrationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ServiceController extends Controller
{
    public function index()
    {
        return view('user.service');
    }

    public function itrFiling()
    {
        // Fetch all ITR plans from the database, ordered by price low to high
        $plans = CustomSupport::where('source_type', 'ITR')
            ->where('status', true)
            ->orderBy('price', 'asc')
            ->get();

        return view('user.itr-filing', compact('plans'));
    }

    /**
     * Handles the AJAX submission for the ITR application flow.
     */
    public function storeItrApplication(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required.'], 401);
        }

        $request->validate([
            'source_id'        => 'required|integer|exists:custom_support,id',
            'total_price'      => 'required|numeric',
            'document_method'  => 'required|in:Email,Upload,WhatsApp',
            'payment_mode'     => 'required|in:Online,UPI,Email,WhatsApp,Chat',
        ]);

        try {
            $userId   = Auth::id();
            $sourceId = $request->source_id;

            //  Check existing PENDING application
            $existingPendingApp = UserRegistrationForm::where('user_id', $userId)
                ->where('source_id', $sourceId)
                ->where('form_status', 'pending')
                ->first();

            //  REUSE pending application

            if ($existingPendingApp) {

                $docRow = UserItrDocument::where('application_id', $existingPendingApp->id)->first();

                return response()->json([
                    'success'        => true,
                    'message'        => 'Existing pending application reused.',
                    'application_id' => $existingPendingApp->id,
                    'reused'         => true,
                    'documents'      => $docRow
                        ? explode(',', $docRow->document_name)
                        : []
                ], 200);
            }


            //  Create NEW application if last one is success / failed
            $newApplication = UserRegistrationForm::create([
                'user_id'         => $userId,
                'source_id'       => $sourceId,
                'total_price'     => $request->total_price,
                'payment_status'  => false,
                'form_status'     => 'pending',
                'document_method' => $request->document_method,
                'payment_mode'    => $request->payment_mode,
            ]);

            return response()->json([
                'success'        => true,
                'message'        => 'New application created.',
                'application_id' => $newApplication->id,
                'reused'         => false
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create application.'
            ], 500);
        }
    }


    public function uploadItrDocuments(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Validation (already blocks DOCX)
        $request->validate(
            [
                'application_id'  => 'required|integer|exists:user_registration_form,id',
                'documents'       => 'required|array',
                'documents.*'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'document_names'  => 'nullable|array',
            ],
            [
                'documents.*.mimes' => 'Only PDF, JPG, JPEG, and PNG files are allowed.',
                'documents.*.max'   => 'Each document must not exceed 5MB.',
            ]
        );

        $application = UserRegistrationForm::where('id', $request->application_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$application) {
            return response()->json(['error' => 'Invalid application'], 404);
        }

        $files = $request->file('documents');
        $names = $request->input('document_names', []);

        $storedPaths = [];
        $storedNames = [];

        $userId        = Auth::id();
        $applicationId = $application->id;

        //  Fetch or create document row
        $docRow = UserItrDocument::firstOrNew([
            'user_id'        => $userId,
            'application_id' => $applicationId,
        ]);

        // DELETE OLD FILES (REPLACE MODE)
        // if ($docRow->exists && $docRow->document_path) {
        //     foreach (explode(',', $docRow->document_path) as $oldPath) {
        //         if (Storage::disk('public')->exists($oldPath)) {
        //             Storage::disk('public')->delete($oldPath);
        //         }
        //     }
        // }

        // //  STORE NEW FILES
        // foreach ($files as $i => $file) {

        //     $docName = $names[$i]
        //         ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        //     // Sanitize document name
        //     $safeDocName = Str::slug($docName, '_');

        //     $extension = $file->getClientOriginalExtension();

        //     // REQUIRED FORMAT:
        //     // userid_applicationid_documentname.extension
        //     $filename = "{$userId}_{$applicationId}_{$safeDocName}.{$extension}";

        //     $path = $file->storeAs(
        //         "itr-documents",
        //         $filename,
        //         'public'
        //     );

        //     $storedPaths[] = $path;
        //     $storedNames[] = $docName;
        // }

        // // REPLACE DB VALUES (NO APPEND)
        // $docRow->document_path = implode(',', $storedPaths);
        // $docRow->document_name = implode(',', $storedNames);
        // $docRow->save();

        // Existing data
        $existingPaths = $docRow->document_path
            ? explode(',', $docRow->document_path)
            : [];

        $existingNames = $docRow->document_name
            ? explode(',', $docRow->document_name)
            : [];

        // Convert existing docs to associative array
        $existingDocs = [];
        foreach ($existingNames as $index => $name) {
            $existingDocs[$name] = $existingPaths[$index];
        }

        // Process uploaded files
        foreach ($files as $i => $file) {

            $docName = $names[$i]
                ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            $safeDocName = Str::slug($docName, '_');
            $extension   = $file->getClientOriginalExtension();

            $filename = "{$userId}_{$applicationId}_{$safeDocName}.{$extension}";

            // If same document already exists → delete old file
            if (isset($existingDocs[$docName])) {
                Storage::disk('taxplus_docs')->delete($existingDocs[$docName]);
            }

            // Store new file
            // $path = $file->storeAs("itr-documents", $filename, 'public');
            $path = $file->storeAs(
                'itr-documents',
                $filename,
                'taxplus_docs'
            );


            // Replace / append in array
            $existingDocs[$docName] = $path;
        }

        // Save merged result
        $docRow->document_name = implode(',', array_keys($existingDocs));
        $docRow->document_path = implode(',', array_values($existingDocs));
        $docRow->save();


        $application->update([
            'form_status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Documents uploaded successfully'
        ]);
    }

    public function getUploadedDocuments($applicationId)
    {
        $docRow = UserItrDocument::where('application_id', $applicationId)
            ->where('user_id', Auth::id())
            ->first();

        return response()->json([
            'documents' => $docRow
                ? explode(',', $docRow->document_name)
                : []
        ]);
    }

    public function requestOfflinePayment(Request $request, $applicationId)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $application = UserRegistrationForm::with(['plan', 'user'])
            ->where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$application) {
            return response()->json(['error' => 'Invalid application'], 404);
        }

        // Update payment status
        $application->update([
            'payment_status' => true, // change column type to string if boolean now
            'form_status'    => 'payment_requested'
        ]);

        // Fetch uploaded documents for this application
        $docRow = UserItrDocument::where('application_id', $applicationId)
            ->where('user_id', Auth::id())
            ->first();

        $documentPaths = [];
        $documentNames = [];

        if ($docRow && $docRow->document_path) {
            $paths = explode(',', $docRow->document_path);
            $names = explode(',', $docRow->document_name);

            foreach ($paths as $index => $path) {
                $absolutePath = Storage::disk('taxplus_docs')->path($path);
                if (file_exists($absolutePath)) {
                    $documentPaths[] = $absolutePath;
                    $documentNames[] = $names[$index] ?? basename($path);
                }
            }
        }

        // Notify admin with attachments
        $adminEmail = env('ADMIN_NOTIFICATION_EMAIL', 'admin@capitaltaxplus.com');
        Mail::to($adminEmail)
            ->send(new AdminPaymentNotification($application, $documentPaths, $documentNames));

        return response()->json([
            'success' => true,
            'message' => 'Payment request sent to admin.'
        ]);
    }


    public function checkUserEmail()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();

        return response()->json([
            'email' => $user->mobile ?? null
        ]);
    }
    public function saveUserEmail(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'email' => 'required|email'
        ]);

        $user = Auth::user();

        // Save email into MOBILE column
        $user->mobile = $request->email;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Email saved successfully.'
        ]);
    }

    public function gstFiling()
    {
        return view('user.gst-filing');
    }
}
