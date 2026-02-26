<div class="contact-form pt-50">
    <form method="post" id="contact-form">
        @csrf
        <input type="hidden">
        <div class="row">
            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                <input type="text" name="name" placeholder="Full Name" required="">
            </div>
            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                <input type="email" name="email" placeholder="Email Address" required="">
            </div>
            <div class="form-group col-lg-12">
                <input type="text" name="subject" placeholder="Subject" required="">
            </div>
            <div class="form-group col-lg-12">
                <textarea name="message" placeholder="Message" required=""></textarea>
            </div>
            <div class="form-group col-lg-12 text-center">
                <button class="theme-btn btn-style-one border-0" type="submit">
                    <span class="btn-title">Send Message</span>
                    <span class="fa fa-long-arrow-alt-right p-1"></span>
                </button>
            </div>
        </div>
    </form>
</div>
