@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
    <style>
        .solde-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: .92rem;
            transition: color .25s ease;
        }

        /* Flèche montante — montant positif */
        .solde-badge .arrow-up {
            display: none;
            font-size: .8rem;
            color: #10b981;
            animation: bounceUp .4s cubic-bezier(.34, 1.56, .64, 1);
        }

        /* Flèche descendante — montant négatif */
        .solde-badge .arrow-down {
            display: none;
            font-size: .8rem;
            color: #ef4444;
            animation: bounceDown .4s cubic-bezier(.34, 1.56, .64, 1);
        }

        @keyframes bounceUp {
            0% {
                transform: translateY(4px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes bounceDown {
            0% {
                transform: translateY(-4px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* États */
        .solde-badge.is-positive {
            color: #10b981;
        }

        .solde-badge.is-positive .arrow-up {
            display: inline;
        }

        .solde-badge.is-negative {
            color: #ef4444;
        }

        .solde-badge.is-negative .arrow-down {
            display: inline;
        }

        .solde-delta {
            font-size: .78rem;
            font-weight: 500;
            min-height: 1.1rem;
            transition: opacity .25s;
        }

        .solde-delta.positive {
            color: #10b981;
        }

        .solde-delta.negative {
            color: #ef4444;
        }

        .input-montant:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 .2rem rgba(99, 102, 241, .2) !important;
        }

        @keyframes countUp {
            from {
                opacity: .4;
                transform: translateY(3px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .solde-animating {
            animation: countUp .2s ease forwards;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/datatable/datatables/datatable.custom.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // ── 1. Init DataTables ──
            $('#basic-bs').DataTable({
                pageLength: 5,
                columnDefs: [{orderable: false, targets: [1, 2]}],
                language: {
                    search: "Rechercher :",
                    lengthMenu: "Afficher _MENU_ membres",
                    info: "Membres _START_ à _END_ sur _TOTAL_",
                    paginate: {previous: "‹", next: "›"},
                    zeroRecords: "Aucun membre trouvé",
                }
            });

            // ── 2. Délégation d'événement sur le <table> (toutes pages) ──
            document.getElementById('basic-bs').addEventListener('input', function (e) {
                const input = e.target.closest('.input-montant');
                if (!input) return;

                const userId = input.dataset.userid;
                const soldeBase = parseFloat(input.dataset.soldebase) || 0;
                const montant = parseFloat(input.value) || 0;
                const nouveau = soldeBase + montant;

                const badge = document.getElementById('solde-badge-' + userId);
                const valEl = document.getElementById('solde-val-' + userId);
                const delta = document.getElementById('solde-delta-' + userId);
                if (!badge || !valEl || !delta) return;

                // Animation valeur
                valEl.classList.remove('solde-animating');
                void valEl.offsetWidth;
                valEl.classList.add('solde-animating');
                valEl.textContent = formatFCFA(nouveau);

                // Reset classes badge
                badge.classList.remove('is-positive', 'is-negative');
                delta.classList.remove('positive', 'negative');

                if (montant > 0) {
                    badge.classList.add('is-positive');
                    delta.classList.add('positive');
                    delta.textContent = '+ ' + formatFCFA(montant);
                    delta.style.opacity = '1';
                } else if (montant < 0) {
                    badge.classList.add('is-negative');
                    delta.classList.add('negative');
                    delta.textContent = '− ' + formatFCFA(Math.abs(montant));
                    delta.style.opacity = '1';
                } else {
                    // montant = 0 : retour à l'état initial
                    valEl.textContent = formatFCFA(soldeBase);
                    delta.textContent = '';
                    delta.style.opacity = '0';
                }
            });

            // ── 3. Formateur FCFA ──
            function formatFCFA(n) {
                return new Intl.NumberFormat('fr-FR').format(Math.round(n)) + ' FCFA';
            }
        });
    </script>
@endpush

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <h4>Cotisation Banque Scolaire</h4>
                    @if($seance)
                        <span class="text-muted">
                            Séance du {{ \Illuminate\Support\Carbon::parse($seance->date_seance)->format('d/m/Y') }}
                        </span>
                    @else
                        <div class="alert alert-warning dark mt-2" role="alert">
                            <p class="mb-0">
                                Aucune <a class="alert-link text-white" href="{{ route('seances.index') }}">séance</a>
                                n'est ouverte. Merci d'en ouvrir une avant d'enregistrer les cotisations.
                            </p>
                        </div>
                    @endif
                </div>

                <div class="card-body">

                    <form wire:submit.prevent="enregistrerCotisations">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle" id="basic-bs">
                                <thead class="table-light">
                                <tr>
                                    <th>Membre</th>
                                    <th style="width:220px;">Montant (FCFA) <small class="text-muted fw-normal">—
                                            négatif autorisé</small></th>
                                    <th style="width:220px;">Solde BS</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $user)
                                    @php
                                        $compte    = $user->comptes->first(fn($c) => $c->type?->name === 'BS');
                                        $soldeBase = $compte ? (float) $compte->sde : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>
                                            <input
                                                type="number"
                                                wire:model="montants.{{ $user->id }}"
                                                style="text-align:center"
                                                step="5"
                                                class="btn-pill digits input-montant"
                                                data-userid="{{ $user->id }}"
                                                data-soldebase="{{ $soldeBase }}"
                                                placeholder="0"
                                            >
                                        </td>
                                        <td>
                                            <div id="solde-badge-{{ $user->id }}" class="solde-badge">
                                                    <span id="solde-val-{{ $user->id }}">
                                                        {{ number_format($soldeBase, 0, ',', ' ') }} FCFA
                                                    </span>
                                                <span class="arrow-up">↑</span>
                                                <span class="arrow-down">↓</span>
                                            </div>
                                            <div id="solde-delta-{{ $user->id }}" class="solde-delta"
                                                 style="opacity:0"></div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($seance)
                            <button class="btn btn-primary mt-3" type="submit">
                                <span wire:loading wire:target="enregistrerCotisations"
                                      class="spinner-border spinner-border-sm me-1"></span>
                                Enregistrer les cotisations
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
