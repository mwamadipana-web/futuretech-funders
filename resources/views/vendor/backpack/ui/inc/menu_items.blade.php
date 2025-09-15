{{-- This file is used for menu items by any Backpack v6 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

@if(backpack_auth()->check())
    {{-- All authenticated users see all menu items --}}
    <x-backpack::menu-item title="Users" icon="la la-users" :link="backpack_url('user')" />
    <x-backpack::menu-item title="Students" icon="la la-graduation-cap" :link="backpack_url('student')" />
    <x-backpack::menu-item title="Investors" icon="la la-dollar-sign" :link="backpack_url('investor')" />
    <x-backpack::menu-item title="Mentors" icon="la la-user-tie" :link="backpack_url('mentor')" />
    <x-backpack::menu-item title="Projects" icon="la la-rocket" :link="backpack_url('project')" />
@endif