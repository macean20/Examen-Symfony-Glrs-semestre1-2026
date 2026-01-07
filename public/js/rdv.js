function showPage(page) {
    const pages = ['page-demande', 'page-mes-demandes', 'page-secretaire'];
    pages.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });

    const targetId = page === 'demande'
        ? 'page-demande'
        : page === 'mes-demandes'
            ? 'page-mes-demandes'
            : 'page-secretaire';

    const target = document.getElementById(targetId);
    if (target) target.style.display = 'block';
}
