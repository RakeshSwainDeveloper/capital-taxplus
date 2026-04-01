<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private $blogs = [
        [
            'slug' => 'importance-of-filing-income-tax-return-on-time',
            'title' => 'Importance of Filing Income Tax Return on Time',
            'category' => 'Income Tax',
            'excerpt' => 'Filing your Income Tax Return on time is a crucial step in maintaining your financial health. Understand why late filing attracts penalties and how staying compliant benefits you...',
            'content' => '<p>Filing your Income Tax Return (ITR) on time is not just a legal obligation but also a crucial step in maintaining financial health. Late filing can attract significant penalties and interest under section 234F of the Income Tax Act.</p>
            <p><strong>Why is it important?</strong></p>
            <ul>
                <li><strong>Avoid Penalties:</strong> A late filing fee of up to ₹5,000 can be levied if you file after the due date.</li>
                <li><strong>Carry Forward Losses:</strong> You cannot carry forward losses from businesses or capital gains if the return is not filed on time.</li>
                <li><strong>Faster Refunds:</strong> Early filers get their tax refunds processed significantly faster by the department.</li>
                <li><strong>Easy Loan Approvals:</strong> ITR serves as standard proof of income, which is strictly required while applying for home loans, vehicle loans, and even visas.</li>
            </ul>
            <p>Don’t wait for the last minute! Use Capital Taxplus to quickly file your returns and stay completely worry-free.</p>',
            'published_at' => '2024-03-15',
        ],
        [
            'slug' => 'gst-registration-who-needs-it-and-why',
            'title' => 'GST Registration: Who Needs It and Why?',
            'category' => 'GST',
            'excerpt' => 'GST registration is mandatory for certain businesses crossing the threshold limit. Learn about the complete criteria, benefits of Input Tax Credit, and legal requirements...',
            'content' => '<p>GST registration is required for businesses whose aggregate turnover exceeds the prescribed limit. Threshold limits generally stand at ₹40 lakhs for goods suppliers and ₹20 lakhs for service providers, but vary for special category states.</p>
            <p><strong>Benefits of GST Registration:</strong></p>
            <ul>
                <li><strong>Legal Recognition:</strong> Get recognized universally as an authorized supplier of goods or services.</li>
                <li><strong>Input Tax Credit (ITC):</strong> Claim ITC on taxes you have paid on purchases and utilize it for payment of taxes on your sales.</li>
                <li><strong>Inter-state Sales:</strong> Mandatory if you are selling goods or services outside your state boundaries.</li>
                <li><strong>e-Commerce:</strong> If you plan to sell through platforms like Amazon or Flipkart, GST is mandatory regardless of turnover.</li>
            </ul>
            <p>Operating without GST registration when eligible can lead to strict financial penalties and confiscation of goods. Our expert consultants at Capital Taxplus can register your business seamlessly within days!</p>',
            'published_at' => '2024-03-10',
        ],
        [
            'slug' => '10-common-mistakes-while-filing-itr',
            'title' => 'Top 10 Common Mistakes While Filing ITR',
            'category' => 'Tax Filing',
            'excerpt' => 'Avoid these common mistakes that taxpayers often make while filing returns which lead to notices and massive delays in refunds...',
            'content' => '<p>Filing Income Tax Returns can be complex, and taxpayers often make mistakes that lead to notices from the Income Tax Department. Here are some of the most common errors to avoid:</p>
            <ol>
                <li><strong>Choosing the Wrong ITR Form:</strong> Selecting the incorrect form (e.g. using ITR-1 instead of ITR-2 when you have capital gains) invalidates your return.</li>
                <li><strong>Not Reporting All Income:</strong> Income from savings bank interest, FDs, dividends, and minor freelancing gigs must be fully reported.</li>
                <li><strong>Ignoring Form 26AS/AIS:</strong> Always reconcile your TDS with Form 26AS and Annual Information Statement (AIS) before submitting. Discrepancies here trigger automatic notices.</li>
                <li><strong>Forgetting to Verify the Return:</strong> Your ITR filing is incomplete without e-verification. You must verify within 30 days of filing.</li>
                <li><strong>Incorrect Personal Details:</strong> Double-check your PAN, Aadhaar linking, bank account number, and IFSC code to prevent refund failures.</li>
            </ol>
            <p>Want a flawless tax filing experience? Connect with our Head Business Consultants at Capital Taxplus for 100% accurate tax filing.</p>',
            'published_at' => '2024-02-28',
        ],
    ];

    public function index()
    {
        return view('user.blog', ['blogs' => $this->blogs]);
    }

    public function show($slug)
    {
        $blog = collect($this->blogs)->firstWhere('slug', $slug);

        if (!$blog) {
            abort(404);
        }

        return view('user.blog-show', [
            'blog' => $blog,
            'recentBlogs' => collect($this->blogs)->take(3)
        ]);
    }
}
