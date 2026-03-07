<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HeartBeat - Help / FAQ</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #0d0000; /* Dark red-black */
            font-family: 'Poppins', sans-serif;
            color: #f2f2f2;
        }

        .section-title {
            font-size: 42px;
            font-weight: 700;
            color: #ff1a1a; /* Updated red */
            margin-bottom: 15px;
            text-shadow: 0 0 8px rgba(255, 0, 0, 0.5);
        }

        .sub-text {
            font-size: 18px;
            color: #cccccc; /* Light grey */
            margin-bottom: 40px;
        }

        .accordion-button {
            background-color: #1a0000; /* Dark red box */
            color: #f0f0f0;
            border-radius: 10px;
            border: 1px solid #330000; /* Subtle border */
        }

        .accordion-button:not(.collapsed) {
            background-color: #330000; /* Active red shade */
            color: white;
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 0, 0, 0.45);
        }

        .accordion-body {
            background-color: #1f0000; /* Deep red */
            color: #f0f0f0;
            border-radius: 0 0 10px 10px;
            border: 1px solid #330000;
        }

        .faq-icon {
            color: #ff1a1a; /* Neon red */
            margin-right: 10px;
        }

        a {
            color: #ff2e74; /* Red-pink link */
        }

        a:hover {
            color: #ff4d8c;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- PAGE HEADER -->
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="section-title">Help / FAQ</h1>
            <p class="sub-text">
                Find answers to the most common questions about HeartBeat. Learn how to get the best experience.
            </p>
        </div>
    </div>

    <!-- FAQ ACCORDION -->
    <div class="row">
        <div class="col-12">
            <div class="accordion" id="faqAccordion">

                <!-- FAQ 1 -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="faqOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            <i class="bi bi-question-circle faq-icon"></i> How does HeartBeat detect my mood?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                             HeartBeat uses AI-powered face recognition to detect your current emotional state. 
    Once your mood is identified, it provides personalized content including music, short videos, stories, and diary writing.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="faqTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            <i class="bi bi-question-circle faq-icon"></i> Is my data private?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes. HeartBeat ensures your data is secure. Facial recognition and text inputs are processed locally in the browser and never shared with third parties.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="faqThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            <i class="bi bi-question-circle faq-icon"></i> Can I use HeartBeat on mobile?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Absolutely! HeartBeat is fully responsive and works on all modern mobile devices, tablets, and desktops.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="faqFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                            <i class="bi bi-question-circle faq-icon"></i> What types of content does HeartBeat provide?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Based on your detected emotion, HeartBeat offers a variety of personalized content:
    <ul>
        <li>🎵 Music</li>
        <li>🎬 Short Videos</li>
        <li>📖 Short Stories</li>
        <li>✍️ Diary Writing</li>
    </ul>
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="faqFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                            <i class="bi bi-question-circle faq-icon"></i> How can I give feedback or report issues?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            You can contact us directly via our <a href="{{route('ContactUs')}}">Contact Us page</a> or email us at support@heartbeat0506.com.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
