<?php
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <h1 class="fw-bold mb-3">Get In Touch</h1>
            <p class="text-secondary">Have a question about our collections or your order? We're here to help.</p>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-md-5">
            <div class="bg-white p-4 shadow-sm h-100">
                <h5 class="fw-bold mb-4">Contact Information</h5>
                <div class="d-flex mb-4">
                    <div class="me-3 text-primary-color fs-4"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Our Showroom</h6>
                        <p class="text-secondary mb-0">House 12, Road 4, Dhanmondi, Dhaka 1205</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="me-3 text-primary-color fs-4"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone Number</h6>
                        <p class="text-secondary mb-0">+880 1234 567890</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="me-3 text-primary-color fs-4"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Email Support</h6>
                        <p class="text-secondary mb-0">info@sharibd.com</p>
                    </div>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">Follow Us</h6>
                <div class="social-links">
                    <a href="#" class="btn btn-outline-primary rounded-circle me-2"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="bg-white p-4 shadow-sm">
                <h5 class="fw-bold mb-4">Send Us a Message</h5>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="button" class="btn btn-primary px-5 py-3 rounded-pill fw-bold"
                                onclick="alert('Message sent! We will get back to you soon.')">SEND MESSAGE</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>