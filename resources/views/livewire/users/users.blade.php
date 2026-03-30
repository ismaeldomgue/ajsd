@push('scripts')

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('createModal'))
                    ?? new bootstrap.Modal(document.getElementById('createModal'));
                modal.hide();
            });
        });
    </script>

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal-edituser', () => {
                document.querySelectorAll('[id^="edituser-"]').forEach(el => {
                    const modal = bootstrap.Modal.getInstance(el)
                        ?? new bootstrap.Modal(el);
                    modal.hide();
                });
            });
        });
    </script>

@endpush

<div class="container-fluid">
    <div class="row project-cards">
        <div class="col-md-12 project-list">
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="nav nav-tabs border-tab" id="top-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link">
                                    <i data-feather="target"></i>Liste des membres ({{ $users->count() }})
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0 me-0"></div>
                        <a class="btn btn-primary" wire:click="resetFields()" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i data-feather="plus-square"> </i>Créer une nouveau membre
                        </a>
                        <x-modal-create-user :parrains="$parrains"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($users as $user)
                <div class="col-xl-4 col-sm-6 col-xxl-3 col-ed-4 box-col-4" wire:key="user-{{ $user->id }}">

                    <div class="card social-profile">
                        <div class="card-body">
                            <div class="social-img-wrap">
                                <div class="social-img">
                                    <img class="img-fluid" src="{{ asset('assets/images/avtar/user.png') }}" alt="profile">
                                </div>
                                <div class="edit-icon">
                                    <svg>
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#profile-check') }}"></use>
                                    </svg>
                                </div>
                            </div>
                            <div class="social-details">
                                <h5 class="mb-1"><a href="#">{{ $user->name }}</a></h5><span
                                    class="f-light">{{ $user->telephone }}</span>
                                <ul class="card-social">
                                    <li>
                                        <a class="btn btn-xs btn-outline-warning" wire:click="editUser({{ $user->id }})" data-bs-toggle="modal" data-bs-target="#edituser-{{ $user->id }}">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="btn btn-xs btn-outline-danger" data-bs-toggle="modal" data-bs-target="#user-{{ $user->id }}">
                                            <i class="fa fa-trash-o"></i>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="social-follow">
                                    <li>
                                        <h5 class="mb-0">500</h5><span class="f-light">Posts</span>
                                    </li>
                                    <li>
                                        <h5 class="mb-0">8.0k</h5><span class="f-light">Followers</span>
                                    </li>
                                    <li>
                                        <h5 class="mb-0">570</h5><span class="f-light">Following</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <x-modal-delete-user :user="$user"/>

                    <x-modal-edit-user :user="$user" :parrains="$parrains"/>

                </div>
            @endforeach
        </div>
    </div>
</div>
