<div class="itr-sidebar">
  <div class="itr-ad-content">
    <h3>📅 Book Your ITR Filing Appointment</h3>
    <p>Get expert help filing your ITR. Schedule your consultation today!</p>
    <button type="button" class="btn-book-now">Book Now</button>
  </div>
  <button type="button" class="close-sidebar">&times;</button>
</div>

<!-- Booking Modal -->
<div class="modal fade itr-modal" id="itrBookingModal" tabindex="-1" aria-labelledby="itrBookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">

      <!-- Modal Header -->
      <div class="modal-header text-white" style=" background: linear-gradient(135deg, #1e3a8a, #007bff); border-top-left-radius: 10px; border-top-right-radius: 10px;">
        <h5 class="modal-title fw-bold" id="itrBookingModalLabel">
          <i class="bi bi-calendar2-check me-2"></i> Book Your ITR Filing Appointment
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <p class="modal-sub-headline">
          <i class="bi bi-shield-check me-1 text-primary"></i>
          Fill in your details below to schedule your Income Tax Return (ITR) filing appointment. Our tax expert will contact you to confirm your booking.
        </p>
        <form id="itrBookingForm" class="needs-validation" novalidate>
          <div class="row g-3">

            <div class="col-md-6">
              <label for="type" class="form-label">Select Service</label>
              <select class="form-select form-select-lg" id="type" name="type" required>
                <option value="">— Choose a Service —</option>
                <option value="itr">ITR Filing</option>
                <option value="gst">GST Compliance</option>
                <option value="other">Other Services</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="book_date" class="form-label">Preferred Date</label>
              <div class="position-relative">
                <i class="bi bi-calendar3 text-primary position-absolute" style="top: 50%; transform: translateY(-50%); left: 16px; z-index: 4; pointer-events: none;"></i>
                <input type="text" class="form-control form-control-lg" id="book_date" name="book_date" placeholder="Select Date" style="padding-left: 2.75rem;" required readonly>
              </div>
            </div>

            <div class="col-md-6">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="col-md-6">
              <label for="mobile" class="form-label">Mobile Number</label>
              <input type="tel" class="form-control form-control-lg" id="mobile" name="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" required>
            </div>

            <div class="col-12">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="example@email.com" required>
            </div>

          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-gradient">
              <i class="bi bi-calendar2-check me-2"></i> Confirm
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>