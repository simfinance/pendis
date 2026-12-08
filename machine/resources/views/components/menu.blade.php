@php
    $menu   = getMenuParent();
@endphp

@foreach($menu as $value)

    @php
        $menu_child     = getMenuChild($value->id);
        $current_url    = Route::current()->getName();
        $current_modul  = getModul($current_url);
    @endphp

    @if(count($menu_child) == 0)
        <li class="{{$value->class}}">
            @if($value->class != "nav-header")
                <a href="@if($value->route_name != NULL) {{route($value->route_name)}} @else#@endif" class="nav-link @if($value->route_name == $current_url) active @endif">
                    <i class="nav-icon {{$value->icon}}"></i>
                    <p>
                        {{$value->nama_menu}}
                    </p>
                </a>
            @else
                <li class="{{$value->class}}">{{$value->nama_menu}}</li>
            @endif
        </li>
    @else
        <li class="nav-item @if($value->modul == $current_modul) menu-open @endif">
            <a href="#" class="nav-link">
                <i class="nav-icon {{$value->icon}}"></i>
                <p>
                    {{$value->nama_menu}}
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                @foreach($menu_child as $child)

                    @php
                        $menu_grand_child     = getMenuChild($child->id);
                    @endphp

                    @if(count($menu_grand_child) == 0)
                        <li class="nav-item">
                            <a href="{{route($child->route_name)}}" class="nav-link @if($child->route_name == $current_url) active @endif">
                                <i class="far {{$child->icon}} nav-icon"></i>
                                <p> {{$child->nama_menu}}</p>
                            </a>
                        </li>
                    @else
                        <ul class="nav nav-treeview">
                            @foreach($menu_grand_child as $grand_child)
                                <li class="nav-item">
                                    <a href="{{route($grand_child->route_name)}}" class="nav-link @if($grand_child->route_name == $current_url) active @endif">
                                        <i class="far {{$grand_child->icon}} nav-icon"></i>
                                        <p> {{$grand_child->nama_menu}}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach
            </ul>
        </li>
    @endif
@endforeach
