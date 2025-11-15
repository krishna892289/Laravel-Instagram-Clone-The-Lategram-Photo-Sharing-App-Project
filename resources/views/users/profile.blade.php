@extends('users.dashboard')
@section('body')
    <div class="container mt-3 p-3">
        <div class="row align-items-center">
            <div class="col-md-5 text-end">
                <img src="{{ asset('profiles/' . auth()->user()->image) }}" alt="profile_image"
                    style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
            </div>
            <div class="col-md-7">
                <h4 class="mb-1">{{ auth()->user()->username }} <a href="#" data-bs-toggle="modal"
                        data-bs-target="#settings"><i class="bi bi-gear-wide"></i></a></h4>

                <div class="modal fade" id="change_password" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="d-grid gap-2">
                                    <form action="{{ route('change_password') }}" method="POST">
                                        @csrf
                                        <input type="password" name="old_password" class="form-control mb-3"
                                            placeholder="Enter Old Password">
                                        <input type="password" name="new_password" class="form-control mb-3"
                                            placeholder="Enter New Password">
                                        <input type="password" name="new_password_confirmation" class="form-control mb-3"
                                            placeholder="Confirm New Password">
                                        <button class="btn btn-primary w-100 mb-3" type="submi">Change Password</button>
                                    </form>
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-muted mb-0">{{ auth()->user()->name }}</p>
                <div class="row w-50">
                    <div class="col-auto">{{ $posts->count() }} posts</div>
                    <div class="col-auto">
                        <a href="#" class="btn border-0 btn-sm nav-link" data-bs-toggle="modal"
                            data-bs-target="#followers_modal">{{ $followers->count() }} followers
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="#" class="btn border-0 btn-sm nav-link" data-bs-toggle="modal"
                            data-bs-target="#followings_modal">
                            {{ $followings->count() }} followings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2 ">
        <button class="mx-auto btn btn-light w-50" type="button" data-bs-toggle="modal" data-bs-target="#edit_profile">Edit
            Profile</button>
        <div class="modal fade" id="edit_profile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content  border-0 rounded-4">
                    <div class="modal-body">
                        <legend><b>Edit Profile</b></legend>
                        <div class="card d-flex flex-row align-items-center justify-content-between p-3 rounded shadow-sm">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('profiles') . '/' . auth()->user()->image }}" alt="Profile Photo"
                                    class="rounded-circle me-3" width="60" height="60" />
                                <div>
                                    <div class="fw-bold mb-0">{{ auth()->user()->username }}</div>
                                    <div class="text-secondary small">{{ auth()->user()->name }}</div>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-sm fw-semibold px-3" data-bs-toggle="modal"
                                    data-bs-target="#changeimagemodal" type="button">
                                    Change photo
                                </button>
                            </div>
                        </div>
                        <form action="{{ route('update_profile') }}" method="POST">
                            @csrf
                            <fieldset>

                                <div class="mt-3">
                                    <label for="usernameinputedit" style="font-weight:bold"
                                        class="form-label">Username</label>
                                    <input type="text" id="usernameinputedit" class="form-control"
                                        placeholder="Change Username" name="username"
                                        value="{{ auth()->user()->username }}">
                                </div>
                                <div class="mt-3">
                                    <label for="nameinputedit" style="font-weight:bold" class="form-label">Name
                                    </label>
                                    <input type="text" id="nameinputedit" name="name" class="form-control"
                                        placeholder="Change Name" value="{{ auth()->user()->name }}">
                                </div>

                                <div class="mt-3">
                                    <label for="emailinputedit" style="font-weight:bold" class="form-label">Email
                                        @if (empty(auth()->user()->email))
                                            <span class="text-danger">(No Email Found Please add email)</span>
                                        @endif
                                    </label>
                                    <input type="text" name="email" id="emailinputedit" class="form-control"
                                        placeholder="Change email" value="{{ auth()->user()->email }}">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm fw-semibold mt-3">Submit</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="changeimagemodal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="d-grid gap-2">
                            <h4 class="text-center">Change Profile Photo</h4>
                            <button class="btn btn-light text-primary" type="button"
                                onclick="$('#profilePhotoInput').click();">Upload Photo</button>
                            <form id="profilePhotoForm" action="{{ route('update_photo') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <input class="d-none" type="file" name="image" id="profilePhotoInput"
                                    accept="image/*" />
                            </form>
                            <form action="{{ route('remove_profile_photo') }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-light text-danger w-100">Remove
                                    Current Photo
                                </button>
                            </form>

                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mx-5">
        @forelse ($posts as $post)
            <div class="col-md-3 mt-3 p-1 mb-0">
                <div class="card h-50">
                    <a href="javascript:;" onclick="comments({{ $post->id }});" data-bs-toggle="modal"
                        data-bs-target="#post_modal{{ $post->id }}">

                        <img class="card-img-top" src="{{ asset('posts/' . $post->post) }}" alt="Post Image"
                            style="width: 100%;height: 300px;object-fit: cover;background: #f0f0f0;">

                    </a>
                </div>
            </div>


            <div class="modal fade" id="post_modal{{ $post->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body p-0">
                            <div class="row g-0">
                                <div class="col-md-7 bg-black d-flex align-items-center justify-content-center">
                                    <img class="img-fluid"
                                        style="width: 100%; height: auto; max-height: 90vh; object-fit: contain;"
                                        src="{{ asset('posts/' . $post->post) }}" alt="Post Image">
                                </div>

                                <div class="col-md-5 d-flex flex-column">
                                    <div class="p-3 border-bottom">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle overflow-hidden me-2"
                                                    style="width: 40px; height: 40px;">
                                                    <img src="{{ asset('profiles/' . $post->user->image) }}"
                                                        class="object-fit-cover w-100 h-100" alt="">
                                                </div>
                                                <strong>{{ $post->user->username }}</strong>
                                            </div>
                                            <div class="dropdown">
                                                <a class="nav-link" href="#" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <i class="bi bi-three-dots fs-5"></i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    @if (auth()->user()->id == $post->user_id)
                                                        <li>
                                                            <a class="dropdown-item" href="#"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#edit_modal{{ $post->id }}">Edit
                                                                Post</a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                <form action="{{ route('post_delete') }}" method="post"
                                                                    class="m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="post_id"
                                                                        value="{{ $post->id }}">
                                                                    <button class="dropdown-item text-danger"
                                                                        type="submit">Delete
                                                                        Post</button>
                                                                </form>
                                                            </a>
                                                        </li>
                                                    @else
                                                        <li>
                                                            <span class="dropdown-item">Nothing
                                                                Here</span>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-3 flex-grow-1 overflow-auto" style="max-height: 60vh;">
                                        <p><strong>{{ $post->user->username }}</strong>
                                            {{ $post->description }}</p>
                                        <hr>

                                        <div id="comments{{ $post->id }}"></div>
                                    </div>

                                    <div class="p-3 border-top">
                                        <p class="text-muted small mb-0">
                                            {{ $post->created_at->diffForHumans() }}
                                        </p>
                                    </div>

                                    <div class="p-3 border-top bg-light">
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" class="form-control"
                                                id="commentbox{{ $post->id }}" name="comment"
                                                placeholder="Write a comment..." maxlength="200">
                                            <button onclick="add_comment({{ $post->id }})"
                                                class="btn btn-outline-dark">
                                                <i class="bi bi-send"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="edit_modal{{ $post->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Post</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('edit_posts_submit') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                                    <img class="card-img-top" style="max-height: 300px; width: 100%; object-fit: cover;"
                                        src="{{ asset('posts/' . $post->post) }}" alt="Post Image">
                                    <label for="choose_file" class="form-label">Change Post:</label>
                                    <input class="form-control form-control-lg" name="file"
                                        id="choose_file{{ $post->id }}" type="file">
                                </div>
                                <div>
                                    <label for="add_description" class="form-label">Add Description</label>
                                    <input class="form-control form-control-lg" name="description"
                                        id="add_description{{ $post->id }}" type="text"
                                        value="{{ $post->description }}">
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-light">Save Changes</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>No Posts Found</p>
            </div>
        @endforelse
    </div>


    <div class="modal fade " id="followers_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Followers</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @forelse ($followers as $follower)
                        <table class="table table-responsive">
                            <tr class="remove_follower{{ $follower->user->id }}">
                                <td>
                                    <img style="width: 100px; height: auto;"
                                        src="{{ asset('profiles') . '/' . $follower->user->image }}" alt="">
                                </td>
                                <td>
                                    {{ $follower->user->name }}
                                </td>
                                <td> <button onclick="remove_follower('{{ $follower->user->id }}')"
                                        class="btn btn-light btn-sm">
                                        Remove Follower</button>
                                </td>
                            </tr>
                        </table>
                    @empty
                        Nobody Followed You yet
                    @endforelse
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade " id="followings_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Followings</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @forelse ($followings as $following)
                        <table class="table table-responsive">
                            <tr>
                                <td>
                                    <img style="width: 100px; height: auto;"
                                        src="{{ asset('profiles') . '/' . $following->following->image }}"
                                        alt="">
                                </td>
                                <td>
                                    {{ $following->following->name }}
                                </td>
                                <td>
                                    <button onclick="follow('{{ $following->following->id }}')"
                                        class="btn btn-primary btn-sm follow_status{{ $following->following->id }}">
                                        Unfollow</button>
                                </td>
                            </tr>
                        </table>
                    @empty
                        You are not following anybody
                    @endforelse
                </div>

            </div>
        </div>
    </div>


    @include('users.scripts')
@endsection
