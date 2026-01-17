<div class="nav-topbar">
    <div class="container">
        <div class="top-menu">
            <a class="navbar-brand p-0" href="{{ url('/') }}">
                <img src="{{ url('/api/images/web/logo.webp') }}" width="115" height="60" alt="Triumfo Inc logo" class="img-fluid" loading="lazy"/>
            </a>
            <button class="navbar-toggler d-lg-none d-inline-block" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <img loading="lazy" src="{{ url('/web/images/menu.png') }}" alt="Menu Triumfo Us" width="30" height="30"/>
            </button>
            <ul class="navtop-details">
                <li><a href="mailto:{{ env('MAIL_FROM_ADDRESS') }}" class="transformnone">
                    <img src="{{ url('/api/images/web/mailicon.webp') }}" width="36" height="17" alt="triumfo-telphone" loading="lazy"/> {{ env('MAIL_FROM_ADDRESS') }}
                </a></li>
                <li><a href="{{ url('/get-booth-quotation') }}" class="calldha">Get Booth Quotation</a></li>
                <li><a href="{{ url('/schedule-a-call') }}" class="call2dha">Schedule Call</a></li>
                <li>
                    <div id="google_translate_element"></div>
                </li>
            </ul>
        </div>
    </div>
</div>

