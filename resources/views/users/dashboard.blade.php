@extends('layout')

@section('hero')
    <div class="d-flex vh-100">
        @include('users.sidebar')
        <div class="flex-grow-1 overflow-auto">
            <div class="container-fluid">
                @hasSection('body')
                    @yield('body')
                @else
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mx-auto" style="max-width: 570px;">
                                <div class="d-flex flex-wrap gap-2 mb-2 p-2 overflow-auto">

                                    @if ($my_story_thumbnail)
                                        <div>
                                            <div class="rounded-circle border border-primary border-4 overflow-hidden"
                                                style="width: 100px; height: 100px;">
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#my_story_modal">
                                                    <img src="{{ asset('stories/' . $my_story_thumbnail->story) }}"
                                                        alt="My Story" class="w-100 h-100 object-fit-cover">
                                                </a>
                                            </div>
                                            <div style="position: relative;left:4.3rem;top:-2.7rem">
                                                <a href="#"><i style="font-size:30px;onmouseover:"
                                                        class="bi bi-plus-circle-fill text-light" data-bs-toggle="modal"
                                                        data-bs-target="#create_story_modal"></i></a>
                                            </div>
                                            <p class="text-center" style="top:-2rem;position: relative;">My Story</p>
                                        </div>


                                        <div class="modal fade" id="my_story_modal" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0">
                                                    <div class="modal-header border-0 d-flex align-items-center">
                                                        <div class="d-flex align-items-center">
                                                            <div class="rounded-circle overflow-hidden me-2"
                                                                style="width: 40px; height: 40px;">
                                                                <img src="{{ asset('profiles/' . $my_story_thumbnail->user->image) }}"
                                                                    class="object-fit-cover w-100 h-100" alt="">
                                                            </div>
                                                            <strong>{{ $my_story_thumbnail->user->username }} (My
                                                                Story)</strong>
                                                        </div>



                                                        <div class="dropdown ms-auto">
                                                            <a class="nav-link" href="#" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="bi bi-three-dots fs-5"></i>
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#edit_story_collapse">
                                                                        Edit</button>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        id="delete_story_button">Delete</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>


                                                    <div class="modal-body p-0 bg-black">
                                                        <div id="edit_story_collapse" class="collapse">
                                                            <form name="update_story_form" id="update_story_form"
                                                                enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="file" name="image"
                                                                    class="form-control-sm">
                                                                <button type="submit" class="btn btn-primary">
                                                                    Save Changes
                                                                </button>
                                                            </form>
                                                        </div>


                                                        <div id="my_story_carousel" class="carousel slide">
                                                            <div class="carousel-inner">
                                                                @foreach ($my_stories as $my_story)
                                                                    <div id="my_story{{ $my_story->id }}"
                                                                        class="carousel-item @if ($my_story->id == $my_story_thumbnail->id) active @endif">
                                                                        <img src="{{ asset('stories/' . $my_story->story) }}"
                                                                            class="d-block w-100"
                                                                            style="object-fit: contain; max-height: 90vh;">
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <button class="carousel-control-prev" type="button"
                                                                data-bs-target="#my_story_carousel" data-bs-slide="prev">
                                                                <span class="carousel-control-prev-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="visually-hidden">Previous</span>
                                                            </button>
                                                            <button class="carousel-control-next" type="button"
                                                                data-bs-target="#my_story_carousel" data-bs-slide="next">
                                                                <span class="carousel-control-next-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="visually-hidden">Next</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div style="position: relative;">
                                            <a href="#"><i style="font-size:70px;onmouseover:"
                                                    class="bi bi-plus-circle-fill text-secondary" data-bs-toggle="modal"
                                                    data-bs-target="#create_story_modal"></i></a>
                                            <p class="text-center">Add Story</p>
                                        </div>
                                    @endif

                                    @forelse ($stories_thumbnail as $story_thumbnail)
                                        <div>
                                            <div class="rounded-circle border border-danger border-4 overflow-hidden"
                                                style="width: 100px; height: 100px;">
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#story_thumbnail_modal{{ $story_thumbnail->id }}">
                                                    <img src="{{ asset('stories/' . $story_thumbnail->story) }}"
                                                        alt="Story" class="w-100 h-100 object-fit-cover">
                                                </a>
                                            </div>
                                            <p class="text-center text-secondary" style="max-width: 100px;overflow:hidden">
                                                {{ $story_thumbnail->user->username }}</p>
                                        </div>

                                        <div class="modal fade" id="story_thumbnail_modal{{ $story_thumbnail->id }}"
                                            tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0">
                                                    <div class="modal-header border-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="rounded-circle overflow-hidden me-2"
                                                                style="width: 40px; height: 40px;">
                                                                <img src="{{ asset('profiles/' . $story_thumbnail->user->image) }}"
                                                                    class="object-fit-cover w-100 h-100" alt="">
                                                            </div>
                                                            <strong>{{ $story_thumbnail->user->username }}</strong>
                                                        </div>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body p-0 bg-black">

                                                        <div id="carousel{{ $story_thumbnail->user_id }}"
                                                            class="carousel slide">
                                                            <div class="carousel-inner">

                                                                @foreach ($stories as $story)
                                                                    @if ($story->user_id == $story_thumbnail->user_id)
                                                                        <div
                                                                            class="carousel-item @if ($story->id == $story_thumbnail->id) active @endif">
                                                                            <img src="{{ asset('stories/' . $story->story) }}"
                                                                                class="d-block w-100"
                                                                                style="object-fit: contain; max-height: 90vh;">
                                                                        </div>
                                                                    @endif
                                                                @endforeach

                                                            </div>

                                                            <button class="carousel-control-prev" type="button"
                                                                data-bs-target="#carousel{{ $story_thumbnail->user_id }}"
                                                                data-bs-slide="prev">
                                                                <span class="carousel-control-prev-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="visually-hidden">Previous</span>
                                                            </button>
                                                            <button class="carousel-control-next" type="button"
                                                                data-bs-target="#carousel{{ $story_thumbnail->user_id }}"
                                                                data-bs-slide="next">
                                                                <span class="carousel-control-next-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="visually-hidden">Next</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @empty
                                    @endforelse
                                </div>
                            </div>
                            <div id="posts" class="row mx-auto" style="max-width: 470px">
                                @php
                                    $posts = $posts->sortByDesc(function ($post) {
                                        if (
                                            $post->user_id == auth()->id() &&
                                            $post->created_at >= now()->subMinutes(2)
                                        ) {
                                            return 1;
                                        } else {
                                            return 0;
                                        }
                                    });
                                @endphp

                                @forelse ($posts as $post)
                                    <div class="col-12 my-3">
                                        <div class="card h-100 shadow-sm border">
                                            @if ($post->post)
                                                <div class="d-flex align-items-center p-2 border-bottom">
                                                    <div class="rounded-circle overflow-hidden me-2"
                                                        style="width: 40px; height: 40px;">
                                                        <img class="object-fit-cover w-100 h-100"
                                                            src="{{ asset('profiles') . '/' . $post->user->image }}"
                                                            alt="">
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#" class="nav-link p-0 fw-bold"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#profilemodal{{ $post->user->id }}">{{ $post->user->username }}</a>
                                                    </div>

                                                    <div class="ms-auto">
                                                        @php
                                                            if (
                                                                App\Models\Follow::where('user_id', auth()->user()->id)
                                                                    ->where('following_to_user_id', $post->user_id)
                                                                    ->first()
                                                            ) {
                                                                $follow_status = 'Following';
                                                            } else {
                                                                $follow_status = 'Follow';
                                                            }
                                                        @endphp
                                                        @if ($post->user_id != auth()->user()->id)
                                                            <button onclick="follow('{{ $post->user_id }}')"
                                                                class="btn btn-sm btn-primary follow_status{{ $post->user_id }}">
                                                                {{ $follow_status }}
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>

                                                <img class="card-img-top"
                                                    style="height: auto; max-height: 500px; object-fit: cover;"
                                                    src="{{ asset('posts/' . $post->post) }}" alt="Post Image">
                                            @endif
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <div class="d-flex align-items-center">
                                                        @if (App\Models\Like::where('post_id', $post->id)->where('user_id', auth()->user()->id)->first())
                                                            <a href="#" onclick="like('{{ $post->id }}')"
                                                                class="p-0 me-3 text-danger">
                                                                <i
                                                                    class="bi bi-heart-fill like{{ $post->id }} fs-5"></i>
                                                            </a>
                                                        @else
                                                            <a href="#" onclick="like('{{ $post->id }}')"
                                                                class="p-0 me-3 text-danger">
                                                                <i class="bi bi-heart like{{ $post->id }} fs-5"></i>
                                                            </a>
                                                        @endif
                                                        <span id="count_{{ $post->id }}"
                                                            class="me-3">{{ $post->likes_count }}</span>
                                                        <button
                                                            onclick="comments('{{ $post->id }}', '{{ auth()->user()->id }}')"
                                                            class="btn p-0 me-3" data-bs-toggle="modal"
                                                            data-bs-target="#post_modal{{ $post->id }}"><i
                                                                class="bi bi-chat fs-5"></i></button>

                                                        <i class="bi bi-send fs-5"></i>
                                                    </div>

                                                    <button class="btn p-0 ms-auto"><i
                                                            class="bi bi-bookmark fs-5"></i></button>

                                                    <div class="modal fade" id="post_modal{{ $post->id }}"
                                                        tabindex="-1" aria-labelledby="exampleModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-xl modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-body p-0">
                                                                    <div class="row g-0">
                                                                        <div
                                                                            class="col-md-7 bg-black d-flex align-items-center justify-content-center">
                                                                            <img class="img-fluid"
                                                                                style="width: 100%; height: auto; max-height: 90vh; object-fit: contain;"
                                                                                src="{{ asset('posts/' . $post->post) }}"
                                                                                alt="Post Image">
                                                                        </div>

                                                                        <div class="col-md-5 d-flex flex-column">
                                                                            <div class="p-3 border-bottom">
                                                                                <div
                                                                                    class="d-flex align-items-center justify-content-between">
                                                                                    <div class="d-flex align-items-center">
                                                                                        <div class="rounded-circle overflow-hidden me-2"
                                                                                            style="width: 40px; height: 40px;">
                                                                                            <img src="{{ asset('profiles/' . $post->user->image) }}"
                                                                                                class="object-fit-cover w-100 h-100"
                                                                                                alt="">
                                                                                        </div>
                                                                                        <strong>{{ $post->user->username }}</strong>
                                                                                    </div>
                                                                                    <div class="dropdown">
                                                                                        <a class="nav-link" href="#"
                                                                                            data-bs-toggle="dropdown"
                                                                                            aria-expanded="false">
                                                                                            <i
                                                                                                class="bi bi-three-dots fs-5"></i>
                                                                                        </a>
                                                                                        <ul class="dropdown-menu">
                                                                                            @if (auth()->user()->id == $post->user_id)
                                                                                                <li>
                                                                                                    <a class="dropdown-item"
                                                                                                        href="#"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#edit_modal{{ $post->id }}">Edit
                                                                                                        Post</a>
                                                                                                </li>
                                                                                                <li>
                                                                                                    <a class="dropdown-item"
                                                                                                        href="#">
                                                                                                        <form
                                                                                                            action="{{ route('post_delete') }}"
                                                                                                            method="post"
                                                                                                            class="m-0">
                                                                                                            @csrf
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="post_id"
                                                                                                                value="{{ $post->id }}">
                                                                                                            <button
                                                                                                                class="dropdown-item text-danger"
                                                                                                                type="submit">Delete
                                                                                                                Post</button>
                                                                                                        </form>
                                                                                                    </a>
                                                                                                </li>
                                                                                            @else
                                                                                                <li>
                                                                                                    <span
                                                                                                        class="dropdown-item">Nothing
                                                                                                        Here</span>
                                                                                                </li>
                                                                                            @endif
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="p-3 flex-grow-1 overflow-auto"
                                                                                style="max-height: 60vh;">
                                                                                <p><strong>{{ $post->user->username }}</strong>
                                                                                    {{ $post->description }}</p>
                                                                                <hr>

                                                                                <div id="comments{{ $post->id }}">
                                                                                </div>
                                                                            </div>

                                                                            <div class="p-3 border-top">
                                                                                <p class="text-muted small mb-0">
                                                                                    {{ $post->created_at->diffForHumans() }}
                                                                                </p>
                                                                            </div>

                                                                            <div class="p-3 border-top bg-light">
                                                                                <div
                                                                                    class="d-flex align-items-center gap-2">
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        id="commentbox{{ $post->id }}"
                                                                                        name="comment"
                                                                                        placeholder="Write a comment..."
                                                                                        maxlength="200">
                                                                                    <button
                                                                                        onclick="add_comment({{ $post->id }})"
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
                                                </div>

                                                <p class="card-text mb-0"><strong>{{ $post->user->username }}</strong>
                                                    {{ $post->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="profilemodal{{ $post->user->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <div class="row align-items-center w-100 g-2">
                                                        <div class="col-auto rounded-circle overflow-hidden"
                                                            style="width: 40px; height: 40px;">
                                                            <img class="object-fit-cover w-100 h-100"
                                                                src="{{ asset('profiles') . '/' . $post->user->image }}"
                                                                alt="">
                                                        </div>
                                                        <div class="col">
                                                            {{ $post->user->username }}
                                                        </div>
                                                        <div class="col-auto text-end">
                                                            @php
                                                                if (
                                                                    App\Models\Follow::where(
                                                                        'user_id',
                                                                        auth()->user()->id,
                                                                    )
                                                                        ->where('following_to_user_id', $post->user_id)
                                                                        ->first()
                                                                ) {
                                                                    $follow_status = 'Following';
                                                                } else {
                                                                    $follow_status = 'Follow';
                                                                }
                                                            @endphp
                                                            @if ($post->user_id == auth()->user()->id)
                                                            @else
                                                                <button onclick="follow('{{ $post->user_id }}')"
                                                                    class="btn btn-primary btn-sm follow_status{{ $post->user_id }}">
                                                                    {{ $follow_status }}
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="container-fluid">
                                                        <div class="row align-items-center mb-3">
                                                            <div class="col-auto">
                                                                <img src="{{ asset('profiles/' . $post->user->image) }}"
                                                                    alt="profile" class="rounded-circle"
                                                                    style="width: 80px; height: 80px; object-fit: cover;">
                                                            </div>
                                                            <div class="col">
                                                                <h5 class="mb-0">
                                                                    {{ $post->user->username }}
                                                                </h5>
                                                                <p class="text-muted mb-0">
                                                                    {{ $post->user->name }}</p>
                                                                <div class="d-flex gap-3 small text-muted mt-2">
                                                                    <span><strong>{{ $post->user->posts->count() }}</strong>
                                                                        posts</span>
                                                                    <span><strong>{{ $post->user->followers->count() }}</strong>
                                                                        followers</span>
                                                                    <span><strong>{{ $post->user->followings->count() }}</strong>
                                                                        following</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row g-2">
                                                            @forelse ($post->user->posts as $user_post)
                                                                <div class="col-6">
                                                                    <div class="card border-0">
                                                                        <img src="{{ asset('posts/' . $user_post->post) }}"
                                                                            alt="User Post"
                                                                            class="w-100 rounded object-fit-cover"
                                                                            style="height: 150px; object-fit: cover;">
                                                                    </div>
                                                                </div>
                                                            @empty
                                                                <p class="text-center text-muted">No posts
                                                                    yet
                                                                </p>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer"></div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (auth()->user()->id == $post->user_id)
                                        <div class="modal fade" id="edit_modal{{ $post->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                            Edit Post</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('edit_posts_submit') }}" method="POST"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            <div>
                                                                <input type="hidden" name="post_id"
                                                                    value="{{ $post->id }}">
                                                                <img class="card-img-top"
                                                                    style="max-height: 300px; width: 100%; object-fit: cover;"
                                                                    src="{{ asset('posts/' . $post->post) }}"
                                                                    alt="Post Image">
                                                                <label for="choose_file_{{ $post->id }}_edit"
                                                                    class="form-label">Change
                                                                    Post:</label>
                                                                <input class="form-control form-control-lg" name="file"
                                                                    id="choose_file_{{ $post->id }}_edit"
                                                                    type="file">
                                                            </div>
                                                            <div>
                                                                <label for="add_description_{{ $post->id }}_edit"
                                                                    class="form-label">Add
                                                                    Description</label>
                                                                <input class="form-control form-control-lg"
                                                                    name="description"
                                                                    id="add_description_{{ $post->id }}_edit"
                                                                    type="text" value="{{ $post->description }}">
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save
                                                                    Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                @empty
                                    <div class="col-12 text-center mt-4">
                                        <p>No Posts Found</p>
                                    </div>
                                @endforelse
                            </div>

                        </div>
                        <div class="col-md-4 border border-4 p-4">
                            {{-- right side bar --}}
                            <div
                                class="card d-flex flex-row align-items-center justify-content-between p-3 rounded shadow-sm">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('profiles') . '/' . auth()->user()->image }}" alt="Profile Photo"
                                        class="rounded-circle me-3" width="60" height="60" />
                                    <div>
                                        <div class="fw-bold mb-0"><a href="{{ route('profile') }}"
                                                class="nav-link">{{ auth()->user()->username }}</a>
                                        </div>
                                        <div class="text-secondary small">{{ auth()->user()->name }}</div>
                                    </div>
                                </div>

                                <div>
                                    <form action="{{ route('logout') }}" method="post">
                                        <button class="btn btn-outline-primary border-0" data-bs-toggle="modal"
                                            data-bs-target="#changeimagemodal" type="submit">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-5 m-2">
                                Suggested for You
                                <a href="#" class="nav-link" data-bs-toggle="modal"
                                    data-bs-target="#suggestions_modal">See all</a>
                            </div>

                            <div class="modal fade " id="suggestions_modal" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">All Suggestions</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            @if (count($suggestions) == 1)
                                                No Suggestions yet.
                                            @endif
                                            @forelse ($suggestions as $suggestion)
                                                @if ($suggestion->id != auth()->user()->id)
                                                    <div
                                                        class="card d-flex flex-row align-items-center justify-content-between p-3 mt-3 rounded shadow-sm">
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('profiles') . '/' . $suggestion->image }}"
                                                                alt="Profile Photo" class="rounded-circle me-3"
                                                                width="60" height="60" />
                                                            <div>
                                                                <div class="fw-bold mb-0">
                                                                    <a class="nav-link" href="#"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#profilemodal{{ $suggestion->id }}">{{ $suggestion->username }}</a>
                                                                </div>
                                                                <div class="text-secondary small">{{ $suggestion->name }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <button
                                                                class="btn btn-primary border-0 follow_status{{ $suggestion->id }}"
                                                                onclick="follow('{{ $suggestion->id }}')">
                                                                Follow
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            @empty
                                                No Suggestions yet.
                                            @endforelse
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @php
                                $count = 0;
                            @endphp

                            @forelse ($suggestions as $suggestion)
                                @if (count($suggestions) == 1)
                                    No Suggestions yet.
                                @endif
                                @if ($suggestion->id != auth()->user()->id && $count < 5)
                                    <div
                                        class="card d-flex flex-row align-items-center justify-content-between p-3 mt-3 rounded shadow-sm">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('profiles') . '/' . $suggestion->image }}"
                                                alt="Profile Photo" class="rounded-circle me-3" width="60"
                                                height="60" />
                                            <div>
                                                <div class="fw-bold mb-0">
                                                    <a class="nav-link" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#profilemodal{{ $suggestion->id }}">{{ $suggestion->username }}</a>
                                                </div>
                                                <div class="text-secondary small">{{ $suggestion->name }}</div>
                                            </div>
                                        </div>

                                        <div>
                                            <button class="btn btn-primary border-0 follow_status{{ $suggestion->id }}"
                                                onclick="follow('{{ $suggestion->id }}')">
                                                Follow
                                            </button>
                                        </div>
                                    </div>

                                    @php
                                        $count++;
                                    @endphp
                                @endif
                            @empty
                                No Suggestions yet.
                            @endforelse

                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <div class="modal fade" id="create_post_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Create New Post</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('posts_submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label for="choose_file" class="form-label">Choose File</label>
                            <input class="form-control form-control-lg" name="file" id="choose_file" type="file">
                        </div>
                        <div>
                            <label for="add_description" class="form-label">Add Description</label>
                            <input class="form-control form-control-lg" name="description" id="add_description"
                                type="text">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Share</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="create_story_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Create New Story</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('story_submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label for="choose_file" class="form-label">Choose File</label>
                            <input class="form-control" name="file" id="choose_file" type="file">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Share</button>
                </div>
            </div>
            </form>
        </div>
    </div>

    @include('users.scripts')
@endsection
