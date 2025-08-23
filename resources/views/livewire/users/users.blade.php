
<div class="container-fluid">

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
                                <li><a href="https://www.facebook.com/" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                <li>
                                    <a class="btn btn-xs btn-outline-danger" data-bs-toggle="modal" data-bs-target="#user-{{ $user->id }}">
                                        <i class="fa fa-trash-o"></i>
                                    </a>
                                </li>
                                <li><a href="https://rss.app/" target="_blank"><i class="fa fa-rss"></i></a></li>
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


                <div class="modal fade" id="user-{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="user-{{ $user->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="modal-toggle-wrapper">
                                    <ul class="modal-img">
                                        <li> <img src="{{asset('assets/images/gif/danger.gif')}}" alt="error"></li>
                                    </ul>
                                    <h4 class="text-center pb-2">Ohh! Voulez-vous vraiment supprimer {{$user->name }} {{ $user->id }} ?? </h4>
                                    <br>
                                    <p class="text-center">
                                        Merci de vous rassurer que le membre ne détient aucune écriture comptable dans les livres.
                                        Dans le cas contraire, une suppression souple appliquée.</p>
                                    <button class="btn btn-secondary d-flex m-auto" type="button" wire:click="deleteUser({{ $user->id }})">OK</button>
                                    <br>
                                    <button class="btn rounded-pill w-100 pb-0 dark-toggle-btn" type="button" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endforeach

    </div>
</div>
