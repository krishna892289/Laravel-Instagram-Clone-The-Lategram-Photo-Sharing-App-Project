<div class="row">
    <div class="col">
        <div class="d-flex flex-column flex-shrink-0 p-3 bg-body-tertiary h-100"
            style="width: 280px; position: sticky; top: 0;">
            <a href="/"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
                <svg class="bi pe-none me-2" width="40" height="32" aria-hidden="true">
                    <use xlink:href="#bootstrap"></use>
                </svg>
                <span class="fs-4" style="font-family: 'Lobster', cursive;">Lategram</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link link-body-emphasis">
                        <i class="bi bi-house-door me-2"></i>Home
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link link-body-emphasis" data-bs-toggle="collapse"
                        data-bs-target="#searchbox">
                        <i class="bi bi-search"></i> Search
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link link-body-emphasis">
                        <i class="bi bi-compass"></i> Explore
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link link-body-emphasis">
                        <i class="bi bi-camera-video"></i> Reels
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link link-body-emphasis">
                        <i class="bi bi-send-arrow-up"></i> Messages
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link link-body-emphasis">
                        <i class="bi bi-bell-fill"></i> Notifications
                    </a>
                </li>
                <li>
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-plus-lg"></i> Create
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#create_story_modal">Add Stories</a></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#create_post_modal">Add Posts</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <a href="{{ route('profile') }}" class="nav-link link-body-emphasis">
                        <img style="width:2vw; height: 2vw;" class="rounded-circle"
                            src="{{ asset('profiles') }}/{{ auth()->user()->image }}" alt="profile_image">
                        Profile
                    </a>
                </li>
            </ul>
            <hr>
            <div class="dropdown">
                <a href="#"
                    class="d-flex align-items-center link-body-emphasis text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <strong>
                        <i class="bi bi-border-width"></i> More
                    </strong>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                            data-bs-target="#settings">Settings</a></li>
                    <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}">Log out</a></li>
                </ul>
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
                                <input class="form-control form-control-lg" name="file" id="choose_file"
                                    type="file">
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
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
    </div>
    <div class="col collapse collapse-horizontal p-2" id="searchbox">
        <form class="d-flex" role="search">
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control" id="search_input" placeholder="Search"
                    aria-label="Input group example" aria-describedby="basic-addon1">
            </div>
        </form>
        <div id="search_response"></div>
    </div>
</div>

<div class="modal fade" id="settings" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-light" type="button" data-bs-toggle="modal"
                        data-bs-target="#edit_profile">Edit Profile</button>
                    <button class="btn btn-light" type="button" data-bs-toggle="modal"
                        data-bs-target="#change_password">Change Password</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
