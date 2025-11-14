<!-- footer section start -->
<div class="contact_section layout_padding" style="background-color: #1E93AB; color: #ffffff; padding: 30px 0;">
    <div class="container">
        <div class="row">

            <!-- Address & Contact Info -->
            <div class="col-md-4">
                <div class="location_text mb-3">
                    <ul style="color:#ffffff; list-style:none; padding:0; margin:0;">
                        <li class="mb-1">
                            <i class="fa fa-map-marker" aria-hidden="true"></i> {{ __('contact.address') }}
                        </li>
                        <li class="mb-1">
                            <i class="fa fa-phone" aria-hidden="true"></i> {{ __('contact.call') }} : +01 1234567890
                        </li>
                        <li class="mb-1">
                            <i class="fa fa-envelope" aria-hidden="true"></i> {{ __('contact.email_address') }} :
                            demo@gmail.com
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Header Links -->
            <div class="col-md-4">
                <h5 style="color:#fff;">Quick Links</h5>
                <ul style="list-style:none; padding:0; margin:0;">
                    <li><a href="{{ url('/') }}" style="color:#fff; text-decoration:none;">Home</a></li>
                    <li><a href="{{ url('/about') }}" style="color:#fff; text-decoration:none;">About</a></li>
                    <li><a href="{{ url('/icecream') }}" style="color:#fff; text-decoration:none;">Products</a></li>
                    <li><a href="{{ url('/blog') }}" style="color:#fff; text-decoration:none;">Blog</a></li>

                    <li><a href="{{ url('/contact') }}" style="color:#fff; text-decoration:none;">Contact</a></li>
                </ul>
            </div>

            <!-- Newsletter & Social Icons -->
            <div class="col-md-4">
                <div class="footer_social_icon mt-2">
                    <ul style="list-style:none; display:flex; gap:12px; padding:0; margin:0;">
                        <li><a href="#" style="color:#7c6060; font-size:18px;"><i class="fa fa-facebook"></i></a>
                        </li>
                        <li><a href="#" style="color:#7c5a5a; font-size:18px;"><i class="fa fa-twitter"></i></a>
                        </li>
                        <li><a href="#" style="color:#7b5959; font-size:18px;"><i class="fa fa-linkedin"></i></a>
                        </li>
                        <li><a href="#" style="color:#5f4444; font-size:18px;"><i class="fa fa-instagram"></i></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright_section @if (!Request::is('/')) margin_top90 @endif"
        style="background-color:#1E93AB; color:#ffffff; padding:10px 0;">
        <div class="container text-center">
            <p style="margin:0; font-size:14px; color:#ffffff;">
                © {{ date('Y') }} All Rights Reserved | Developed by <b>Vadhiya Nilesh</b>
            </p>
        </div>
    </div>
</div>
<!-- footer section end -->
