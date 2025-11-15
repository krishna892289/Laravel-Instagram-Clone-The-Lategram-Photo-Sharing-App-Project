<script>
    function follow(user_id) {
        $.ajax({
            url: "{{ route('follow') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'user_id': user_id
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                console.log(response);
                let status = $('.follow_status' + user_id);
                if (response == 'follow') {
                    status.text('Unfollow');
                } else if (response == 'unfollow') {
                    status.text('Follow');
                }
            }
        });
    }

    function remove_follower(follower_user_id) {
        $.ajax({
            url: "{{ route('remove_follower') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'follower_user_id': follower_user_id
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                if (response == 'Follower Removed') {
                    $(".remove_follower" + follower_user_id).hide();
                }
            }
        })
    }

    function comments(post_id, user_id) {
        $.ajax({
            url: "{{ route('show_comments') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'post_id': post_id
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                $("#comments" + post_id).html("");
                $.each(response, function(index, data) {
                    $("#comments" + post_id).append(`
                        <div class='row mt-1'>
                            <div class='col-auto'>
                                <img class='img rounded-circle' src="{{ asset('profiles') }}/${data.users.image}" style="max-height:40px; max-width:40px">
                            </div>
                            <div class='col align-self-center'>
                               <b> ${data.users.username} </b> ${data.comment}
                            </div>
                        </div>
                    `);
                    if (data.users.id == user_id) {
                        $("#comments" + post_id).append(`
                        lalaldla
                        `);
                    }
                })
            }
        })
    }

    function add_comment(post_id) {
        let comment_text = $("#commentbox" + post_id).val();
        $.ajax({
            url: "{{ route('add_comment') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'post_id': post_id,
                'comment': comment_text
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                console.log(response);
                $("#commentbox" + post_id).val("");
                comments(post_id);
            }
        });
    }

    function like(post_id) {
        $.ajax({
            url: "{{ route('like') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'post_id': post_id
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                let count = $('#count_' + post_id);
                let currentCount = parseInt(count.text());
                if (response == 'liked') {
                    $(".like" + post_id).removeClass('bi-heart');
                    $(".like" + post_id).addClass('bi-heart-fill');
                    count.text(currentCount + 1);
                } else if (response == 'disliked') {
                    $(".like" + post_id).removeClass('bi-heart-fill');
                    $(".like" + post_id).addClass('bi-heart');
                    count.text(currentCount - 1);
                }
            }
        });
    }

    function follow(user_id) {
        $.ajax({
            url: "{{ route('follow') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'user_id': user_id
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                let status = $('.follow_status' + user_id);
                if (response == 'follow') {
                    status.text('Following');
                } else if (response == 'unfollow') {
                    status.text('Follow');
                }
            }
        });
    }

    function auto_reload() {
        if (window.location.pathname == '/dashboard') {
            setTimeout(function() {
                location.reload();
            }, 5000);
        }
    }

    $(document).ready(function() {
        // auto_reload();


        $("form#update_story_form").on("submit", function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var story_div_id = $(".carousel-item.active").attr('id');
            var story_id = story_div_id.replace('my_story', '');
            formData.append('story_id', story_id);
            $.ajax({
                url: "{{ route('submit_edit_story') }}",
                data: formData,
                dataType: 'json',
                method: 'post',
                contentType: false,
                processData: false,
                success: function(response) {
                    Swal.fire({
                        title: "Story Updated",
                        icon: "success",
                        draggable: true
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            });
        });

        $("#delete_story_button").click(function(e) {
            e.preventDefault();
            var story_div_id = $(".carousel-item.active").attr('id');
            var story_id = story_div_id.replace('my_story', '');
            console.log(story_id);
            $.ajax({
                url: "{{ route('delete_story') }}",
                data: {
                    '_token': '{{ csrf_token() }}',
                    'story_id': story_id
                },
                dataType: 'json',
                method: 'post',
                success: function(response) {
                    Swal.fire({
                        title: "Status Deleted",
                        icon: "success",
                        draggable: true
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            });
        })
    })
    $('#profilePhotoInput').on('change', function() {
        if (this.files.length > 0) {
            $('#profilePhotoForm').submit();
        }
    });

    $("#search_input").keyup(function() {
        let input = $("#search_input").val();
        $.ajax({
            url: "{{ route('search') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'input': input
            },
            dataType: 'json',
            method: 'post',
            success: function(response) {
                console.log(response);
                $("#search_response").html('');
                $.each(response, function(index, data) {
                    $("#search_response").append(`
                    <div
                        class="card d-flex flex-row align-items-center justify-content-between p-3 mt-3 rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('profiles') . '/' }}${data.image}"
                                alt="Profile Photo" class="rounded-circle me-3" width="60"
                                height="60" />
                            <div>
                                <div class="fw-bold mb-0">
                                    <a class="nav-link" href="#" data-bs-toggle="modal"
                                        data-bs-target="#profilemodal${data.id}">${data.username}</a>
                                </div>
                                <div class="text-secondary small">${data.name}</div>
                            </div>
                        </d
                        <div>
                            </div>
                            </div>
                            `);
                })
            }
        });
    })
</script>

{{-- <button class="btn btn-primary border-0 follow_status${data.id}"
    onclick="follow('${data.id}')">
    Follow
</button> --}}
