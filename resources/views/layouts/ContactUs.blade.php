<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HeartBeat - Contact Us</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        background-color: #120000; /* very dark maroon */
        font-family: 'Poppins', sans-serif;
        color: #e8e8e8;
    }

    .section-title {
        font-size: 42px;
        font-weight: 700;
        color: #cc2a4a;      /* dark wine red */
        margin-bottom: 15px;
    }

    .sub-text {
        font-size: 18px;
        color: #b8b8b8;      /* softer grey */
        margin-bottom: 40px;
    }

    .form-control {
        background: #1a0d0d; /* dark muted red-black */
        color: white;
        border: 1px solid #3d1f1f;
        border-radius: 10px;
    }

    .form-control:focus {
        background: #1a0d0d;
        color: white;
        border-color: #662a2a; /* light wine border */
        box-shadow: none;
    }

    /* Soft dark red button */
    .btn-send {
        background-color: #992233; /* muted red */
        border: none;
        border-radius: 30px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        transition: 0.3s;
    }

    .btn-send:hover {
        background-color: #b33747; /* slightly lighter */
    }

    /* Contact info box */
    .contact-info {
        background: #190707; /* deep red-black */
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid #2d0e0e; /* subtle border */
    }

    .contact-info i {
        font-size: 26px;
        color: #cc2a4a; /* dark wine red */
        margin-right: 10px;
    }

    .contact-info h5 {
        color: #e3b6c1; /* soft pinkish grey */
        font-weight: 600;
        margin-top: 10px;
    }

    .contact-info p {
        color: #d8c5c8;
    }
</style>

</head>
<body>

<div class="container py-5">
    @if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif

    <!-- PAGE HEADER -->
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="section-title">Contact Us</h1>
            <p class="sub-text">
                Have questions or feedback? We’d love to hear from you.  
                Reach out and we’ll get back to you shortly.
            </p>
        </div>
    </div>

    <!-- CONTACT ROW -->
    <div class="row">

        <!-- CONTACT FORM -->
        <div class="col-md-7">
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Your Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>

                <div class="mb-3">
                    <label>Your Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                </div>

                <div class="mb-3">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                </div>

                <div class="mb-3">
                    <label>Your Message</label>
                    <textarea class="form-control" name="message" rows="6" placeholder="Your Message" required></textarea>
                </div>

                <button type="submit" class="btn btn-send">Send Message</button>
            </form>
        </div>

        <!-- CONTACT INFO -->
        <div class="col-md-5">

            <div class="contact-info mb-4">
                <i class="bi bi-geo-alt"></i>
                <h5>Address</h5>
                <p>
                    HeartBeat HQ  
                    No. 169, Jaffna Road, Nelliady, Karaveddy,  
                    Jaffna District, Northern Province, Sri Lanka  
                    Postal Code: 40000
                </p>
            </div>

            <div class="contact-info mb-4">
                <i class="bi bi-envelope"></i>
                <h5>Email</h5>
                <p>support@heartbeat0506.com</p>
            </div>

            <div class="contact-info">
                <i class="bi bi-telephone"></i>
                <h5>Phone</h5>
                <p>+94 76 341 9069</p>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
