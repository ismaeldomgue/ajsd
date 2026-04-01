@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
    <style>
        .badge-statut {
            font-size: .78rem;
            padding: .35em .65em;
        }

        .preview-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .88rem;
            transition: background .2s;
        }

        .preview-box.eligible {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .preview-box.ineligible {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .progress {
            height: 6px;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/datatable/datatables/datatable.custom.js') }}"></script>
    <script>
        function initPretsTable() {
            if ($.fn.DataTable.isDataTable('#table-prets')) {
                $('#table-prets').DataTable().destroy();
            }
            $('#table-prets').DataTable({
                pageLength: 10,
                order: [[3, 'desc']],
                columnDefs: [{orderable: false, targets: [7]}],
                language: {
                    search: "Rechercher :", lengthMenu: "Afficher _MENU_ prêts",
                    info: "_START_–_END_ sur _TOTAL_", paginate: {previous: "‹", next: "›"},
                    zeroRecords: "Aucun prêt trouvé",
                }
            });
        }

        document.addEventListener('DOMContentLoaded', initPretsTable);

        // Fermeture des modals
        ['close-modal', 'close-modal-action', 'close-modal-edit'].forEach(evt => {
            window.addEventListener(evt, () => {
                document.querySelectorAll('.modal.show').forEach(el => {
                    bootstrap.Modal.getInstance(el)?.hide();
                });
            });
        });
    </script>
@endpush

@php
    $compteAjsd = $this->getCompteAjsd();
    $sdeAjsd = (!$compteAjsd || $compteAjsd->sde < $montant) ? 0 : $compteAjsd->sde;
@endphp

<div class="container-fluid">

    <div class="row">
        <div class="sm-12">
            {{-- ══════════════════════════════════════════ --}}
            {{-- Tableau des prêts                          --}}
            {{-- ══════════════════════════════════════════ --}}
            <div class="card">
                {{-- ══════════════════════════════════════════ --}}
                {{-- En-tête                                    --}}
                {{-- ══════════════════════════════════════════ --}}
                <div class="card-header pb-0 card-no-border">
                    <div class="col-sm-12 d-flex justify-content-between align-items-center">
                        <div>

                            <h4 class="mb-0">
                                Prêts — Banque Scolaire <br>
                            </h4>
                            @if($seance)
                                <span
                                    class="text-muted">Séance du : {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</span>
                            @endif
                        </div>
                        <span
                            class="text-muted"> Montant disponible : {{ number_format($sdeAjsd, 0, ',', ' ') }} FCFA </span>

                        <div class="d-flex gap-2">
                            @if($seance)
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalOctroi">
                                    + Nouveau prêt
                                </button>
                            @else
                                <span class="badge bg-danger">Aucune séance ouverte</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div wire:ignore.self class="table-responsive">
                        <table class="table table-bordered table-hover align-middle" id="table-prets">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Membre</th>
                                <th>Montant</th>
                                <th>Date octroi</th>
                                <th>Échéance</th>
                                <th>Remboursé</th>
                                <th>Reste dû</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($prets as $pret)
                                <tr>
                                    <td>{{ $pret->id }}</td>
                                    <td>{{ $pret->user->name }}</td>
                                    <td>{{ number_format($pret->montant, 0, ',', ' ') }} <small
                                            class="text-muted">+ {{ number_format($pret->interets, 0, ',', ' ') }}
                                            int.</small></td>
                                    <td>{{ $pret->date_octroi->format('d/m/Y') }}</td>
                                    <td class="{{ $pret->statut === 'en_retard' ? 'text-danger fw-bold' : '' }}">
                                        {{ $pret->date_echeance->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ number_format($pret->montant_rembourse, 0, ',', ' ') }} FCFA
                                        <div class="progress mt-1">
                                            <div class="progress-bar bg-success"
                                                 style="width: {{ $pret->montant_du > 0 ? round($pret->montant_rembourse / $pret->montant_du * 100) : 0 }}%">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">{{ number_format($pret->solde_restant, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        @php
                                            $badgeClass = match($pret->statut) {
                                                'en_cours'  => 'bg-primary',
                                                'solde'     => 'bg-success',
                                                'renouvele' => 'bg-secondary',
                                                'en_retard' => 'bg-danger',
                                                default     => 'bg-light text-dark',
                                            };
                                            $badgeLabel = match($pret->statut) {
                                                'en_cours'  => 'En cours',
                                                'solde'     => 'Soldé',
                                                'renouvele' => 'Renouvelé',
                                                'en_retard' => 'En retard',
                                                default     => $pret->statut,
                                            };
                                        @endphp
                                        <span class="badge badge-statut {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                        @if($pret->derogation)
                                            <span class="badge badge-statut bg-warning text-dark ms-1"
                                                  title="{{ $pret->motif_derogation }}">Dérogation</span>
                                        @endif
                                    </td>
                                    <td class="d-flex flex-wrap gap-1">
                                        @if(in_array($pret->statut, ['en_cours', 'en_retard']))
                                            <button class="btn btn-sm btn-success"
                                                    wire:click="preparerAction({{ $pret->id }}, 'BS-AV')"
                                                    data-bs-toggle="modal" data-bs-target="#modalAction"
                                                    title="Enregistrer un versement">
                                                <i class="fa fa-money"></i>
                                            </button>
                                        @endif

                                        @if($pret->montant_rembourse == 0 && in_array($pret->statut, ['en_cours', 'en_retard']))
                                            <button class="btn btn-sm btn-warning"
                                                    wire:click="preparerModification({{ $pret->id }})"
                                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                                    title="Modifier le prêt">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                        @endif

                                        @if($pret->statut === 'en_cours' && $pret->montant_rembourse == 0 && !$pret->pret_origine_id)
                                            <button class="btn btn-sm btn-danger"
                                                    wire:click="supprimerPret({{ $pret->id }})"
                                                    wire:confirm="Supprimer ce prêt ? Cette action est irréversible."
                                                    title="Supprimer le prêt">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        @endif

                                        @if($pret->statut === 'en_retard')
                                            <button class="btn btn-sm btn-primary"
                                                    wire:click="renouveler({{ $pret->id }})"
                                                    wire:confirm="Renouveler ce prêt échu ?"
                                                    title="Renouveler le prêt">
                                                <i class="fa fa-refresh"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════ --}}
            {{-- Modal : Octroyer un prêt                   --}}
            {{-- ══════════════════════════════════════════ --}}
            <div wire:ignore.self class="modal fade" id="modalOctroi" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Octroyer un prêt BS</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form wire:submit.prevent="octroyer" id="formOctroi">
                                <div class="row g-3">

                                    {{-- Membre --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Membre <span class="text-danger">*</span></label>
                                        <select wire:model.live="user_id"
                                                class="form-select @error('user_id') is-invalid @enderror">
                                            <option value="">— Sélectionner —</option>
                                            @foreach($users as $u)
                                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Montant --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Montant (FCFA) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" wire:model.live="montant" min="500" step="5"
                                               class="form-control @error('montant') is-invalid @enderror"
                                               placeholder="Ex : 50000">
                                        @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Date octroi --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'octroi <span
                                                class="text-danger">*</span></label>
                                        <input type="date" wire:model="date_octroi"
                                               class="form-control @error('date_octroi') is-invalid @enderror">
                                        @error('date_octroi')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Date échéance --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'échéance <span
                                                class="text-danger">*</span></label>
                                        <input type="date" wire:model="date_echeance"
                                               class="form-control @error('date_echeance') is-invalid @enderror">
                                        @error('date_echeance')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Garanties --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Garant(ie)</label>
                                        <input type="text" wire:model="garanties"
                                               class="form-control"
                                               placeholder="Nom du membre Garant ou de la garantie …">
                                    </div>

                                    {{-- Observations --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Observations</label>
                                        <input type="text" wire:model="observations" class="form-control">
                                    </div>

                                    {{-- Preview éligibilité + calcul ──────────── --}}
                                    @if($user_id && $montant)
                                        <div class="col-12">
                                            <div class="preview-box {{ $eligible ? 'eligible' : 'ineligible' }}">
                                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                                    <div>
                                                        <div class="text-muted mb-1">Taux appliqué</div>
                                                        <strong class="text-secondary">{{ $tauxConfig }} %</strong>
                                                    </div>
                                                    <div>
                                                        <div class="text-muted mb-1">Intérêts</div>
                                                        <strong
                                                            class="text-secondary">{{ number_format($interetsPreview, 0, ',', ' ') }}
                                                            FCFA</strong>
                                                    </div>
                                                    <div>
                                                        <div class="text-muted mb-1">Total dû</div>
                                                        <strong
                                                            class="text-secondary">{{ number_format($montantDuPreview, 0, ',', ' ') }}
                                                            FCFA</strong>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="{{ $eligible ? 'text-success' : 'text-danger' }} fw-semibold">
                                                            {{ $eligibiliteMsg }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ── Section dérogation (avoirs insuffisants uniquement) ── --}}
                                        @if($derogationPossible && !$eligible)
                                            <div class="col-12">
                                                <div class="preview-box"
                                                     style="border-color:#f59e0b;background:#fffbeb;">
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox"
                                                               wire:model.live="derogation" id="checkDerogation">
                                                        <label
                                                            class="form-check-label fw-semibold text-secondary"
                                                            for="checkDerogation">
                                                            Dérogation accordée par le bureau
                                                        </label>
                                                    </div>
                                                    @if($derogation)
                                                        <div class="mt-2">
                                                            <label class="form-label mb-1">
                                                                Motif <span class="text-danger">*</span>
                                                                <small class="text-muted">(décision, date,
                                                                    signataire…)</small>
                                                            </label>
                                                            <input type="text" wire:model="motif_derogation"
                                                                   class="form-control @error('motif_derogation') is-invalid @enderror"
                                                                   placeholder="Ex : Décision du bureau du 30/03/2026 — cas social">
                                                            @error('motif_derogation')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" form="formOctroi" class="btn btn-primary"
                                    @if(!$eligible && !($derogationPossible && $derogation)) disabled @endif>
                            <span wire:loading wire:target="octroyer"
                                  class="spinner-border spinner-border-sm me-1"></span>
                                Octroyer le prêt
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════ --}}
            {{-- Modal : Avance / Remboursement             --}}
            {{-- ══════════════════════════════════════════ --}}
            <div wire:ignore.self class="modal fade" id="modalAction" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"> {{ 'Versement - ' . $nomMembre }} </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form wire:submit.prevent="enregistrerMouvement" id="formAction">
                                @if($pret_id_action)
                                    @php $pretActif = $prets->firstWhere('id', $pret_id_action); @endphp
                                    @if($pretActif)
                                        <div class="preview-box mb-3">
                                            <div class="row text-center">
                                                <div class="col">
                                                    <div class="text-muted small">Montant dû</div>
                                                    <strong
                                                        class="text-secondary">{{ number_format($pretActif->montant_du, 0, ',', ' ') }}
                                                        FCFA</strong>
                                                </div>
                                                <div class="col">
                                                    <div class="text-muted small">Déjà remboursé</div>
                                                    <strong
                                                        class="text-success">{{ number_format($pretActif->montant_rembourse, 0, ',', ' ') }}
                                                        FCFA</strong>
                                                </div>
                                                <div class="col">
                                                    <div class="text-muted small">Reste dû</div>
                                                    <strong
                                                        class="text-danger">{{ number_format($pretActif->solde_restant, 0, ',', ' ') }}
                                                        FCFA</strong>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">
                                        Montant (FCFA)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" wire:model="montant_action" min="100" step="5"
                                           class="form-control @error('montant_action') is-invalid @enderror"
                                           placeholder="0">
                                    @error('montant_action')
                                    <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" form="formAction"
                                    class="btn btn-success">
                        <span wire:loading wire:target="enregistrerMouvement"
                              class="spinner-border spinner-border-sm me-1"></span>
                                Confirmer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════ --}}
            {{-- Modal : Modifier un prêt                   --}}
            {{-- ══════════════════════════════════════════ --}}
            <div wire:ignore.self class="modal fade" id="modalEdit" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modifier le prêt
                                @if($edit_pret_id)
                                    <span class="text-muted fs-6">#{{ $edit_pret_id . ' de '. $nomMembre }}</span>
                                @endif
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form wire:submit.prevent="modifierPret" id="formEdit">
                                <div class="row g-3">

                                    {{-- Montant --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Montant (FCFA) <span
                                                class="text-danger">*</span></label>
                                        <input type="number" wire:model.live="edit_montant" min="500" step="5"
                                               class="form-control @error('edit_montant') is-invalid @enderror">
                                        @error('edit_montant')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Preview intérêts --}}
                                    <div class="col-md-6 d-flex align-items-end">
                                        @if($edit_montant)
                                            <div class="preview-box w-100">
                                                <div class="d-flex justify-content-between gap-3">
                                                    <div>
                                                        <div class="text-muted small">
                                                            Intérêts ({{ $tauxConfig }}%)
                                                        </div>
                                                        <strong class="text-secondary">
                                                            {{ number_format($edit_interetsPreview, 0, ',', ' ') }} FCFA
                                                        </strong>
                                                    </div>
                                                    <div>
                                                        <div class="text-muted small">Total dû</div>
                                                        <strong class="text-danger">
                                                            {{ number_format($edit_montantDuPreview, 0, ',', ' ') }}
                                                            FCFA
                                                        </strong>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Date octroi --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'octroi <span
                                                class="text-danger">*</span></label>
                                        <input type="date" wire:model="edit_date_octroi"
                                               class="form-control @error('edit_date_octroi') is-invalid @enderror">
                                        @error('edit_date_octroi')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Date échéance --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'échéance <span
                                                class="text-danger">*</span></label>
                                        <input type="date" wire:model="edit_date_echeance"
                                               class="form-control @error('edit_date_echeance') is-invalid @enderror">
                                        @error('edit_date_echeance')
                                        <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    {{-- Garanties --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Garant(ie)</label>
                                        <input type="text" wire:model="edit_garanties" class="form-control"
                                               placeholder="Nom du garant ou de la garantie …">
                                    </div>

                                    {{-- Observations --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Observations</label>
                                        <input type="text" wire:model="edit_observations" class="form-control">
                                    </div>

                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" form="formEdit" class="btn btn-warning">
                                <span wire:loading wire:target="modifierPret"
                                      class="spinner-border spinner-border-sm me-1"></span>
                                Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
