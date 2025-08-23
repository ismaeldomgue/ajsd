<form class="form-inline search-full col" wire:submit.prevent="search">
    @csrf
    <div class="form-group w-100">
        <div class="Typeahead Typeahead--twitterUsers">
            <div class="u-posRelative">
                <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text"
                       placeholder="Rechercher un membre .." name="query" title="" autofocus
                       wire:model.debounce.300ms="query"
                       @keydown.enter.prevent="$wire.search()">
                <div class="spinner-border Typeahead-spinner" role="status"><span
                        class="sr-only">Chargement...</span></div>
                <i class="close-search" data-feather="x"></i>
            </div>
            <div class="Typeahead-menu"></div>
        </div>
    </div>
</form>


