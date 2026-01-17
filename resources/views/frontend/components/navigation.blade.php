<nav class="navbar navbar-expand-lg p-0">
    <div class="container">
        <button 
            class="navbar-toggler d-lg-none" 
            type="button" 
            data-toggle="collapse" 
            data-target="#navbarSupportedContent" 
            aria-controls="navbarSupportedContent" 
            aria-expanded="false" 
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item active"><a class="nav-link" href="{{ url('/') }}">HOME</a></li>

                @if(isset($mainmenu) && $mainmenu)
                    @foreach($mainmenu as $item)
                        @if($item->has_child === 'yes')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="navDropdown">{{ $item->p_name }}</a>
                                <ul class="dropdown-menu">
                                    @if(isset($submenu) && $submenu)
                                        @foreach($submenu as $subitem)
                                            @if($subitem->parent == $item->id)
                                                <li><a class="dropdown-item" href="{{ url('/' . $subitem->p_slug) }}">{{ $subitem->p_name }}</a></li>
                                            @endif
                                        @endforeach
                                    @endif
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ url('/' . $item->p_slug) }}">{{ $item->p_name }}</a></li>
                        @endif
                    @endforeach
                @endif

                <li class="nav-item"><a class="nav-link" href="{{ url('/contact-us') }}">Contact Us</a></li>
            </ul>
        </div>
    </div>
</nav>

