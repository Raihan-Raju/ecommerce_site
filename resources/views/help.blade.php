@extends('layouts.app')

@section('content')
<div class="container py-5 mt-5">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="display-5 fw-bold"><i class="fas fa-question-circle text-info"></i> Help Center</h1>
            <p class="text-muted lead">How can we help you today?</p>
        </div>
    </div>

    <div class="row align-items-center mb-5 bg-white p-5 rounded-4 shadow-sm border">
        <div class="col-md-6 mb-4 mb-md-0">
            <h3 class="fw-bold mb-3">Frequently Asked Questions</h3>
            <div class="accordion" id="faqAccordion">
                
                <div class="accordion-item shadow-sm mb-3 border-0 rounded">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            How do I track my order?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            You can track your order by clicking on the 'My Orders' link in the top right user menu. From there, you will be able to see the status of all your current and past orders.
                        </div>
                    </div>
                </div>

                <div class="accordion-item shadow-sm mb-3 border-0 rounded">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            What is your return policy?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            We accept returns within 30 days of purchase for a full refund or exchange. Items must be in their original condition and packaging. Please contact support to initiate a return.
                        </div>
                    </div>
                </div>

                <div class="accordion-item shadow-sm border-0 rounded">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Do you ship internationally?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Currently, we primarily ship within North America and select countries in Europe. Please enter your location during checkout to see if we can deliver to you!
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-6 text-center">
            <div class="p-4 bg-light rounded-4 border">
                <i class="fas fa-headset fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold">Still need help?</h4>
                <p class="text-muted">Our customer support team is available 24/7 to assist you with any inquiries.</p>
                <div class="d-grid gap-2 col-8 mx-auto mt-4">
                    <a href="mailto:support@gadaelectronics.com" class="btn btn-primary rounded-pill"><i class="fas fa-envelope me-2"></i> Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
