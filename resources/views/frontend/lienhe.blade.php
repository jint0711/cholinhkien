extends('layouts.frontend')
@section('title', 'Liên hệ')
@section('content')
<!-- Page content -->
<main class="content-wrapper">
    <div class="container mb-4 mt-4">
        <!-- Page title -->
        <h1 class="text-center">Liên hệ</h1>
        <p class="text-center pb-2 pb-sm-3">Điền vào mẫu dưới đây và chúng tôi sẽ trả lời trong vòng 24 giờ</p>
        <!-- Form + Image -->
        <section class="row row-cols-1 row-cols-md-2 g-0 overflow-hidden rounded-5">
            <!-- Contact form -->
            <div class="col bg-body-tertiary py-5 px-4 px-xl-5">
                <form class="needs-validation py-md-2 px-md-1 px-lg-3 mx-lg-3" novalidate>
                    <div class="position-relative mb-4">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control form-control-lg rounded-pill" id="name" required />
                        <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Enter your name!</div>
                    </div>
                    <div class="position-relative mb-4">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control form-control-lg rounded-pill" id="email" required />
                        <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Enter your email address!</div>
                    </div>
                    <div class="position-relative mb-4">
                        <label class="form-label">Subject *</label>
                        <select class="form-select form-select-lg rounded-pill" data-select='{"classNames": {"containerInner": ["form-select", "form-select-lg", "rounded-pill"]}}' required>
                            <option value="">Select subject</option>
                            <option value="General inquiry">General inquiry</option>
                            <option value="Order status">Order status</option>
                            <option value="Product information">Product information</option>
                            <option value="Technical support">Technical support</option>
                            <option value="Website feedback">Website feedback</option>
                            <option value="Account assistance">Account assistance</option>
                            <option value="Security concerns">Security concerns</option>
                        </select>
                        <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Select the subject of your message!</div>
                    </div>
                    <div class="position-relative mb-4">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control form-control-lg rounded-6" id="message" rows="5" required></textarea>
                        <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Write your message!</div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="btn btn-lg btn-dark rounded-pill">Send message</button>
                    </div>
                </form>
            </div>

            <!-- Image -->
            <div class="col position-relative">
                <img src="{{ asset('public/assets/img/cover/form-image.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Image" />
            </div>
        </section>

        <!-- Contacts -->
        <section class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-4">
            <div class="col text-center pt-1 pt-sm-2 pt-md-3">
                <div class="position-relative d-inline-block bg-body-tertiary text-dark-emphasis fs-xl rounded-circle p-4 mb-3">
                    <i class="ci-phone-outgoing position-absolute top-50 start-50 translate-middle"></i>
                </div>
                <h3 class="h6">Điện thoại</h3>
                <ul class="list-unstyled m-0">
                    <li class="nav animate-underline justify-content-center">
                        Tổng đài:
                        <a class="nav-link animate-target fs-base ms-1 p-0" href="tel:+15053753082">+1&nbsp;50&nbsp;537&nbsp;53&nbsp;082</a>
                    </li>
                    <li class="nav animate-underline justify-content-center">
                        Hỗ trợ kỹ thuật:
                        <a class="nav-link animate-target fs-base ms-1 p-0" href="tel:+15053753000">+1&nbsp;50&nbsp;537&nbsp;53&nbsp;000</a>
                    </li>
                </ul>
            </div>
            <div class="col text-center pt-1 pt-sm-2 pt-md-3">
                <div class="position-relative d-inline-block bg-body-tertiary text-dark-emphasis fs-xl rounded-circle p-4 mb-3">
                    <i class="ci-mail position-absolute top-50 start-50 translate-middle"></i>
                </div>
                <h3 class="h6">Email</h3>
                <ul class="list-unstyled m-0">
                    <li class="nav animate-underline justify-content-center">
                        Khách hàng:
                        <a class="nav-link animate-target fs-base ms-1 p-0" href="mailto:info@cartzilla.com">info@cartzilla.com</a>
                    </li>
                    <li class="nav animate-underline justify-content-center">
                        Kỹ thuật:
                        <a class="nav-link animate-target fs-base ms-1 p-0" href="mailto:franchise@cartzilla.com">franchise@cartzilla.com</a>
                    </li>
                </ul>
            </div>
            <div class="col text-center pt-1 pt-sm-2 pt-md-3">
                <div class="position-relative d-inline-block bg-body-tertiary text-dark-emphasis fs-xl rounded-circle p-4 mb-3">
                    <i class="ci-map-pin position-absolute top-50 start-50 translate-middle"></i>
                </div>
                <h3 class="h6">Địa chỉ</h3>
                <ul class="list-unstyled m-0">
                    <li>New York 11741, USA</li>
                    <li>396 Lillian Bolavandy, Holbrook</li>
                </ul>
            </div>
            <div class="col text-center pt-1 pt-sm-2 pt-md-3">
                <div class="position-relative d-inline-block bg-body-tertiary text-dark-emphasis fs-xl rounded-circle p-4 mb-3">
                    <i class="ci-clock position-absolute top-50 start-50 translate-middle"></i>
                </div>
                <h3 class="h6">Giờ làm việc</h3>
                <ul class="list-unstyled m-0">
                    <li>Mon - Fri 8:00 - 18:00</li>
                    <li>Sut - Sun 10:00 - 16:00</li>
                </ul>
            </div>
        </section>
    </div>
</main>
@endsection