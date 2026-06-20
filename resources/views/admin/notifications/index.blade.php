@php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
    $bg = 'light';
} else {
    $text = 'light';
    $bg = 'dark';
}
@endphp
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel ">
        <div class="content">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1 text-{{ $text }}">Send Notification to users</h1>
                    <p class="text-{{ $text }}">Push an in-app notification to users. It will appear in their notification
                        center instantly.</p>
                </div>
                <x-danger-alert />
                <x-success-alert />

                <div class="mb-5 row">
                    <div class="col-md-12">
                        <div class="card p-2 shadow ">
                            <div class="card-body">
                                <form method="post" action="{{ route('sendnotificationtousers') }}">
                                    @csrf
                                    <div class=" form-group">
                                        <h6 class="text-{{ $text }}">Category</h6>
                                        <select class="form-control  text-{{ $text }}" id="category"
                                            name="category">
                                            <option value="All">All Users</option>
                                            <option value="No active plans">Users without active investment plan</option>
                                            <option value="No deposit">Users without any Deposit (likely to be new users)
                                            </option>
                                            <option value="Select Users">Choose Users</option>
                                        </select>
                                    </div>
                                    <div class="form-group d-none" id="select-user-view">
                                        <h6 class="text-{{ $text }}">Select Users (<span
                                                class="text-primary font-bold" id="numofusers">0</span>)
                                        </h6>
                                        <select onChange="SelectPage(this)" name="users[]" multiple
                                            class="form-control select2  text-{{ $text }}" style="width: 100%"
                                            id="showusers"></select>
                                    </div>
                                    <div class="form-group">
                                        <h6 class="text-{{ $text }}">Title</h6>
                                        <input type="text" name="title" value="Notification"
                                            class="form-control  text-{{ $text }}" placeholder="Notification title" required>
                                    </div>
                                    <div class="form-group">
                                        <h6 class="text-{{ $text }}">Type</h6>
                                        <select class="form-control  text-{{ $text }}" name="type">
                                            <option value="info">Info</option>
                                            <option value="success">Success</option>
                                            <option value="warning">Warning</option>
                                            <option value="danger">Danger</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <h6 class="text-{{ $text }}">Link (optional)</h6>
                                        <input type="text" name="link" class="form-control  text-{{ $text }}"
                                            placeholder="e.g. /dashboard or https://...">
                                    </div>
                                    <div class=" form-group">
                                        <h6 class="text-{{ $text }}">Message</h6>
                                        <textarea placeholder="Type your notification message here" class="form-control  text-{{ $text }}" name="message"
                                            rows="5" required></textarea>
                                    </div>
                                    <div class=" form-group">
                                        <button type="submit" class="btn btn-secondary">
                                            <span>Send Notification</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var category = document.querySelector("#category")
        if (category.value == "Select Users") {
            document.querySelector("#select-user-view").classList.remove("d-none")
        } else {
            document.querySelector("#select-user-view").classList.add("d-none")
        }

        $('.select2').select2();

        function SelectPage(elem) {
            var options = elem.options
            var count = 0
            for (var i = 0; i < options.length; i++) {
                if (options[i].selected) count++;
            }
            document.querySelector("#numofusers").textContent = count;
        }


        category.addEventListener('change', function() {
            if (category.value == "Select Users") {
                document.querySelector("#select-user-view").classList.remove("d-none")

                var users = document.querySelector('#showusers')
                users.innerHTML = '';
                fetch("{{ route('fetchusers') }}")
                    .then(response => response.json())
                    .then(data => {
                        data.data.forEach(element => {
                            var usersopt = document.createElement('option');
                            usersopt.value = element.id;
                            usersopt.innerHTML = element.name;
                            users.appendChild(usersopt);
                        });
                    });

            } else {
                document.querySelector("#select-user-view").classList.add("d-none")
            }
        })
    </script>
@endsection
