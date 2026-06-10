<!-- ENQUIRY MODAL START -->
     <div class="enq-overlay" id="enqOverlay">
        <div class="enq-card" id="enqCard">

            <!-- Header -->
            <div class="enq-header">
                <button class="enq-close" id="enqClose" aria-label="Close"><i class="bx bx-x"></i></button>
                <div class="enq-product-tag">
                    <span id="enqProductTag">Enquiry</span>
                </div>
                <p class="enq-title" id="enqProductName">Enquiry Form</p>
                <p class="enq-subtitle">Fill in your details and we'll get back to you shortly.</p>
            </div>

            <!-- Form -->
            <div class="enq-body" id="enqFormWrap">
                <div class="enq-form-row">
                    <div class="enq-group">
                        <label for="enqName">Full Name *</label>
                        <input type="text" id="enqName" placeholder="Your name">
                        <span class="enq-err-msg" id="enqNameErr"><i class="bx bx-error-circle"></i> Required</span>
                    </div>
                    <div class="enq-group">
                        <label for="enqPhone">Phone Number *</label>
                        <input type="tel" id="enqPhone" placeholder="+91 XXXXX XXXXX">
                        <span class="enq-err-msg" id="enqPhoneErr"><i class="bx bx-error-circle"></i> Enter valid number</span>
                    </div>
                </div>

                <div class="enq-group">
                    <label for="enqEmail">Email Address *</label>
                    <input type="email" id="enqEmail" placeholder="you@example.com">
                    <span class="enq-err-msg" id="enqEmailErr"><i class="bx bx-error-circle"></i> Enter valid email</span>
                </div>

                <div class="enq-form-row">
                    <div class="enq-group">
                        <label for="enqLocation">Location / District</label>
                        <input type="text" id="enqLocation" placeholder="e.g. Ernakulam">
                    </div>
                    <div class="enq-group">
                        <label for="enqQuantity">Quantity / Units</label>
                        <input type="text" id="enqQuantity" placeholder="e.g. 1 unit">
                    </div>
                </div>

                <div class="enq-group">
                    <label for="enqProduct">Product Interest</label>
                    <select id="enqProduct">
                        <option value="" disabled selected>Select a product</option>
                    </select>
                </div>

                <div class="enq-group">
                    <label for="enqMessage">Additional Requirements</label>
                    <textarea id="enqMessage" rows="3" placeholder="Describe your requirements, capacity needs, custom specs…"></textarea>
                </div>

                <button class="enq-submit" id="enqSubmit">
                    Send Enquiry <i class="bx bx-send"></i>
                </button>

                <div class="enq-divider">or reach us directly</div>

                <a href="https://wa.me/918714704086" target="_blank" class="enq-whatsapp">
                    <i class="bxl bx-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>

            <!-- Success State -->
            <div class="enq-success" id="enqSuccess">
                <div class="enq-success-icon">
                    <i class="bx bx-check"></i>
                </div>
                <p class="enq-success-title">Enquiry Sent!</p>
                <p class="enq-success-body">Thank you! Our team will review your enquiry and reach out within 24 hours.</p>
                <button class="enq-success-close" id="enqSuccessClose">Done</button>
            </div>

        </div>
    </div>
    <!-- ENQUIRY MODAL END -->


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function loadEnquiryProducts() {

            $.ajax({
                url: '/enquiry/products',
                type: 'GET',
                success: function (res) {

                    if (!res.status) return;

                    let options = '<option value="" disabled selected>Select a product</option>';

                    res.data.forEach(product => {
                        options += `<option value="${product.id}">
                                        ${product.name}
                                    </option>`;
                    });

                    $('#enqProduct').html(options);
                }
            });
        }
    </script>

    <script>
        $(document).ready(function () {

            $('#enqSubmit').on('click', function () {

                let productName = $('#enqProduct option:selected').val()
                    ? $('#enqProduct option:selected').text()
                    : null;

                let data = {
                    name: $('#enqName').val(),
                    phone: $('#enqPhone').val(),
                    email: $('#enqEmail').val(),
                    location: $('#enqLocation').val(),
                    quantity: $('#enqQuantity').val(),
                    product_name: productName,
                    message: $('#enqMessage').val(),
                };

                if (!data.name || !data.phone || !data.email) {
                    alert('Please fill all required fields');
                    return;
                }

                $('#enqSubmit').prop('disabled', true);

                $.ajax({
                    url: "{{ config('services.crm.url') }}/api/enquiries",
                    method: 'POST',
                    data: data,

                    success: function (res) {
                        if (res.status) {
                            $('#enqFormWrap').hide();
                            $('#enqSuccess').addClass('show');
                        }
                    },

                    error: function (xhr) {
                        alert(xhr.responseJSON?.message || 'Submission failed');
                    },

                    complete: function () {
                        $('#enqSubmit').prop('disabled', false);
                    }
                });

            });

        });
    </script>