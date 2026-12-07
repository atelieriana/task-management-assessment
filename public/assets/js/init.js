document.addEventListener('DOMContentLoaded', () => {
    initUI()
})

let initUI = () => {
    $(".select2-target").select2({
        theme: 'bootstrap5',
        selectionCssClass: ':all:'
    })

    $('input[type=date]').flatpickr({
        locale: 'id',
        altInput: true,
        altFormat: "d/m/Y"
    });
}