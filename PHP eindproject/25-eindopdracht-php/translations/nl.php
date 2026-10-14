<?php
declare(strict_types=1);

return [
    // ── Navigatie ────────────────────────────────────────────
    'nav.home'          => 'Home',
    'nav.login'         => 'Inloggen',
    'nav.logout'        => 'Uitloggen',
    'nav.new_post'      => 'Nieuw bericht',

    // ── Site-identiteit ───────────────────────────────────────
    'site.title'        => 'Blog',

    // ── Index ───────────────────────────────────────────────
    'index.title'       => 'Nieuwste berichten',
    'index.welcome'     => 'Welkom op de blog. Berichten verschijnen hier binnenkort.',
    'index.read_more'   => 'Lees meer',

    // ── Bericht ─────────────────────────────────────────────
    'post.by'           => 'Door',
    'post.published_on' => 'Gepubliceerd op',
    'post.updated_on'   => 'Bijgewerkt op',
    'post.edit'         => 'Bewerken',
    'post.delete'       => 'Verwijderen',

    // ── Reacties ────────────────────────────────────────────
    'comment.title'     => 'Reacties',
    'comment.write'     => 'Schrijf een reactie',
    'comment.submit'    => 'Verstuur',
    'comment.name'      => 'Je naam',
    'comment.reply'     => 'Reageer',
    'comment.deleted'   => 'Dit bericht is verwijderd.',
    'comment.deleted_reason' => 'Dit bericht is verwijderd: %reason%.',

    // ── Inloggen ────────────────────────────────────────────
    'auth.username'     => 'Gebruikersnaam',
    'auth.password'     => 'Wachtwoord',
    'auth.login'        => 'Inloggen',
    'auth.error'        => 'Ongeldige gebruikersnaam of wachtwoord.',

    // ── Zoeken ──────────────────────────────────────────────
    'search.title'      => 'Zoeken',
    'search.placeholder'=> 'Zoek op titel, auteur of inhoud…',
    'search.submit'     => 'Zoeken',
    'search.no_results' => 'Geen resultaten gevonden.',
    'search.results_for'=> 'Resultaten voor',

    // ── Sorteren ────────────────────────────────────────────
    'sort.newest'       => 'Nieuwste eerst',
    'sort.oldest'       => 'Oudste eerst',
    'sort.author_az'    => 'Auteur A–Z',
    'sort.author_za'    => 'Auteur Z–A',

    // ── Bericht formulier ────────────────────────────────────
    'post.create'       => 'Nieuw bericht',
    'post.edit_title'   => 'Bericht bewerken',
    'post.title_label'  => 'Titel',
    'post.content_label'=> 'Inhoud',
    'post.status_label' => 'Status',
    'post.status_draft' => 'Concept',
    'post.status_published' => 'Gepubliceerd',
    'post.save'         => 'Opslaan',
    'post.confirm_delete' => 'Weet je zeker dat je dit bericht wilt verwijderen?',
    'post.deleted'      => 'Bericht verwijderd.',

    // ── Reactie moderatie ────────────────────────────────────
    'comment.delete_title'  => 'Reactie verwijderen',
    'comment.reason_label'  => 'Reden van verwijdering',
    'comment.confirm_delete'=> 'Reactie verwijderen',
    'comment.no_comments'   => 'Nog geen reacties. Wees de eerste!',
    'comment.login_to_moderate' => 'Log in om reacties te modereren.',
    'comment.post_as_visitor' => 'Reageer als bezoeker',
    'comment.post_as_user'  => 'Reageer als',

    // ── Zwarte lijst ─────────────────────────────────────────
    'error.blacklist'       => 'Je tekst bevat een verboden woord: %words%.',
    'error.blacklist_title' => 'Je titel bevat een verboden woord: %words%.',

    // ── Fouten ──────────────────────────────────────────────
    'error.403.title'   => '403 — Geen toegang',
    'error.403.message' => 'Je hebt geen toestemming om deze pagina te bekijken.',
    'error.403.back'    => 'Terug naar home',
    'error.404.title'   => '404 — Niet gevonden',
    'error.404.message' => 'De pagina die je zoekt bestaat niet.',
    'error.404.back'    => 'Terug naar home',

    // ── Footer ──────────────────────────────────────────────
    'footer.copyright'  => '© %year% Kevin van Dijk',

    // ── Laatst bezocht ──────────────────────────────────────
    'last_visit'        => 'Laatst bezocht: %datetime%',
    'last_visit.first'  => 'Welkom! Dit is je eerste bezoek.',
];
