@extends('layouts.app')

@section('title', 'Contact STH Shivem Tent House | Event & Catering Enquiries')

@section('content')

    <style>
        ::placeholder {
            font-size: 0.85rem !important;
            /* Smaller placeholder */
            opacity: 0.7;
            /* Slightly lighter */
        }

        .contact-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=1800&q=80');
            background-size: cover;
            background-position: center;
            padding: 120px 0;
            color: white;
        }

        .contact-card {
            background: #ffffff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .contact-details-box {
            background: #faf7f3;
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid #eee;
        }

        .contact-details-box i {
            color: #b99a6c;
        }

        textarea,
        input,
        select {
            border-radius: 10px !important;
            padding: 12px !important;
        }

        .contact-label {
            font-weight: 600;
            color: #333;
        }

        .btn-theme {
            background: #b99a6c;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            color: white;
            transition: 0.3s ease;
        }

        .btn-theme:hover {
            background: #9d835a;
            color: white;
        }
    </style>


    {{-- CONTACT HERO --}}
    <section class="contact-hero text-center">
        <div class="container">
            <h1 class="display-3 fw-bold">Let's Bring Your Event to Life</h1>
            <p class="lead mt-3">From weddings to corporate events & catering, we are here to craft your perfect experience.
            </p>
        </div>
    </section>


    <section class="container py-5">

        <div class="row g-5">

            {{-- FORM --}}
            <div class="col-lg-7">
                <div class="contact-card">
                    <h2 class="fw-bold mb-4">Send Us Your Event Enquiry</h2>

                    <form id="contactForm" action="https://api.web3forms.com/submit" method="POST">
                        <input type="hidden" name="access_key" value="7056664f-a8ab-49f1-ae13-1232d36b669d">
                        @csrf

                        <div class="row">
                            {{-- <div class="col-md-6 mb-3">
                            <label class="contact-label mb-2">Full Name <span style="color:red">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Full Name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="contact-label mb-2">Phone Number <span style="color:red">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Phone Number" required>
                        </div> --}}
                            <div class="col-md-6 mb-3">
                                <label class="contact-label mb-2">Full Name <span style="color:red">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="Enter Full Name">
                                <small class="text-danger error"></small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="contact-label mb-2">Phone Number <span style="color:red">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    placeholder="Enter Phone Number">
                                <small class="text-danger error"></small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="contact-label mb-2">Event Type <span style="color:red">*</span></label>
                                <select name="event_type" id="eventType" class="form-select">
                                    <option value="">Select your event…</option>                                    <option>Wedding</option>
                                    <option>Engagement</option>
                                    <option>Corporate Event</option>
                                    <option>Birthday / Party</option>
                                    <option>Baby Shower</option>
                                    <option>Catering Only</option>
                                    <option>Tent Setup Only</option>
                                    <option>Other</option>
                                </select>
                                <small class="text-danger error"></small>

                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="contact-label mb-2">Event Date</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="contact-label">Event Location <span style="color:red">*</span></label>

                            <input type="text" name="location" id="location" class="form-control">
                            <small class="text-danger error"></small>
                        </div>

                        <div class="mb-3">
                            <label class="contact-label mb-2">Your Message <span style="color:red">*</span></label>
                            <textarea name="message" id="message" class="form-control" rows="3"></textarea>
                            <small class="text-danger error"></small>
                        </div>
                        <div id="successMsg" class="alert alert-success d-none">
    ✅ Thank you! Your enquiry has been sent successfully.
</div>
                        <button type="submit" class="btn-theme">Send</button>
                    </form>
                </div>
            </div>


            {{-- CONTACT DETAILS --}}
            <div class="col-lg-5">
                <div class="contact-details-box">

                    <h2 class="fw-bold mb-4">Contact Details</h2>

                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                        <span class="fw-semibold me-1">Email:</span>
                        <a href="mailto:abhimanyugurjar78@gmail.com" class="text-dark text-decoration-none">
                            abhimanyugurjar78@gmail.com
                        </a>
                    </div>

                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                        <span class="fw-semibold me-1">Phone:</span>
                        <span>+91 81077 59259</span>
                    </div>

                    <div class="d-flex align-items-start mb-2">
                        <i class="bi bi-geo-alt-fill text-primary me-2 mt-1"></i>
                        <span class="fw-semibold me-1">Address:</span>
                        <span> 1773, Jethiyo ki Gali, Nehru Bazar Rd,<br>Jaipur, Rajasthan 302003</span>
                    </div>

                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-clock-fill text-primary me-2"></i>
                        <span class="fw-semibold me-1">Hours:</span>
                        <span>Mon – Sun: 9:00 AM – 9:00 PM</span>
                    </div>

                    <!-- OPTIONAL MAP -->
                   <div class="mt-4">
    <iframe
        src="https://www.google.com/maps?q=Shivem+Tent+House+Jaipur&output=embed"
        width="100%"
        height="250"
        style="border:0; border-radius:12px;"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

                </div>

            </div>

        </div>

    </section>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        let valid = true;
        document.querySelectorAll('.error').forEach(el => el.innerText = '');

        const name = document.getElementById('name');
        const phone = document.getElementById('phone');
        const eventType = document.getElementById('eventType');
        const location = document.getElementById('location');
        const message = document.getElementById('message');
        const successMsg = document.getElementById('successMsg');

        successMsg.classList.add('d-none');

        if (name.value.trim() === '') {
            name.nextElementSibling.innerText = 'Name is required';
            valid = false;
        }

        if (!/^[0-9]{10}$/.test(phone.value.trim())) {
            phone.nextElementSibling.innerText = 'Enter valid 10-digit phone number';
            valid = false;
        }

        if (eventType.value === '') {
            eventType.nextElementSibling.innerText = 'Please select event type';
            valid = false;
        }

        if (location.value.trim() === '') {
            location.nextElementSibling.innerText = 'Location is required';
            valid = false;
        }

        if (message.value.trim() === '') {
            message.nextElementSibling.innerText = 'Message is required';
            valid = false;
        }

        if (!valid) return;

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form)
        }).then(() => {
            successMsg.classList.remove('d-none');
            form.reset();

            setTimeout(() => {
                successMsg.classList.add('d-none');
            }, 5000);
        });
    });
});
</script>

@endsection
