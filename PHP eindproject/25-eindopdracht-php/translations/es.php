<?php
declare(strict_types=1);

return [
    // ── Navegación ──────────────────────────────────────────
    'nav.home'          => 'Inicio',
    'nav.login'         => 'Iniciar sesión',
    'nav.logout'        => 'Cerrar sesión',
    'nav.new_post'      => 'Nuevo artículo',
    
    // ── Identidad del sitio ────────────────────────────────────
    'site.title'        => 'Blog',

    // ── Índice ──────────────────────────────────────────────
    'index.title'       => 'Publicaciones más recientes',
    'index.welcome'     => 'Bienvenido al blog. Los artículos aparecerán aquí pronto.',
    'index.read_more'   => 'Leer más',

    // ── Artículo ────────────────────────────────────────────
    'post.by'           => 'Por',
    'post.published_on' => 'Publicado el',
    'post.updated_on'   => 'Actualizado el',
    'post.edit'         => 'Editar',
    'post.delete'       => 'Eliminar',

    // ── Comentarios ─────────────────────────────────────────
    'comment.title'     => 'Comentarios',
    'comment.write'     => 'Escribe un comentario',
    'comment.submit'    => 'Enviar',
    'comment.name'      => 'Tu nombre',
    'comment.reply'     => 'Responder',
    'comment.deleted'   => 'Este comentario ha sido eliminado.',
    'comment.deleted_reason' => 'Este comentario ha sido eliminado: %reason%.',

    // ── Autenticación ───────────────────────────────────────
    'auth.username'     => 'Usuario',
    'auth.password'     => 'Contraseña',
    'auth.login'        => 'Iniciar sesión',
    'auth.error'        => 'Usuario o contraseña inválidos.',

    // ── Búsqueda ────────────────────────────────────────────
    'search.title'      => 'Buscar',
    'search.placeholder'=> 'Buscar por título, autor o contenido…',
    'search.submit'     => 'Buscar',
    'search.no_results' => 'No se encontraron resultados.',
    'search.results_for'=> 'Resultados para',

    // ── Ordenar ─────────────────────────────────────────────
    'sort.newest'       => 'Más recientes',
    'sort.oldest'       => 'Más antiguos',
    'sort.author_az'    => 'Autor A–Z',
    'sort.author_za'    => 'Autor Z–A',

    // ── Formulario de artículo ────────────────────────────────
    'post.create'       => 'Crear artículo',
    'post.edit_title'   => 'Editar artículo',
    'post.title_label'  => 'Título',
    'post.content_label'=> 'Contenido',
    'post.status_label' => 'Estado',
    'post.status_draft' => 'Borrador',
    'post.status_published' => 'Publicado',
    'post.save'         => 'Guardar',
    'post.confirm_delete' => '¿Estás seguro de que quieres eliminar este artículo?',
    'post.deleted'      => 'Artículo eliminado.',

    // ── Moderación de comentarios ───────────────────────────────
    'comment.delete_title'  => 'Eliminar comentario',
    'comment.reason_label'  => 'Motivo de eliminación',
    'comment.confirm_delete'=> 'Eliminar este comentario',
    'comment.no_comments'   => 'Aún no hay comentarios. ¡Sé el primero!',
    'comment.login_to_moderate' => 'Inicia sesión para moderar comentarios.',
    'comment.post_as_visitor' => 'Publicar como visitante',
    'comment.post_as_user'  => 'Publicar como',

    // ── Lista negra ──────────────────────────────────────────
    'error.blacklist'       => 'Tu texto contiene una palabra prohibida: %words%.',
    'error.blacklist_title' => 'Tu título contiene una palabra prohibida: %words%.',

    // ── Errores ─────────────────────────────────────────────
    'error.403.title'   => '403 — Prohibido',
    'error.403.message' => 'No tienes permiso para acceder a esta página.',
    'error.403.back'    => 'Volver al inicio',
    'error.404.title'   => '404 — No encontrado',
    'error.404.message' => 'La página que buscas no existe.',
    'error.404.back'    => 'Volver al inicio',

    // ── Pie de página ───────────────────────────────────────
    'footer.copyright'  => '© %year% Kevin van Dijk',

    // ── Última visita ───────────────────────────────────────
    'last_visit'        => 'Última visita: %datetime%',
    'last_visit.first'  => '¡Bienvenido! Esta es tu primera visita.',
];
