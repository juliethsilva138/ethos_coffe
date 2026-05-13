document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.pqrs-pill-group').forEach(function (group) {
        group.querySelectorAll('.pqrs-pill').forEach(function (pill) {
            pill.addEventListener('click', function () {
                group.querySelectorAll('.pqrs-pill').forEach(function (p) {
                    p.classList.remove('selected');
                });
                pill.classList.add('selected');
                var radio = pill.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });
    });

    var commentArea = document.getElementById('comentario');
    var charCounter = document.getElementById('char-counter');

    if (commentArea && charCounter) {
        commentArea.addEventListener('input', function () {
            var len = commentArea.value.length;
            charCounter.textContent = len + ' / 1000';
            charCounter.classList.remove('warning', 'danger');
            if (len >= 950) {
                charCounter.classList.add('danger');
            } else if (len >= 800) {
                charCounter.classList.add('warning');
            }
        });
    }

    var pqrsForm = document.getElementById('pqrs-form');
    var submitBtn = document.getElementById('pqrs-submit');

    if (pqrsForm && submitBtn) {
        pqrsForm.addEventListener('submit', function (e) {
            var nombres = document.getElementById('nombres');
            var apellidos = document.getElementById('apellidos');
            var correo = document.getElementById('correo');
            var comentario = document.getElementById('comentario');
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var valid = true;

            [nombres, apellidos, comentario].forEach(function (field) {
                if (field && field.value.trim() === '') {
                    field.style.borderColor = '#c0392b';
                    valid = false;
                } else if (field) {
                    field.style.borderColor = '';
                }
            });

            if (correo && !emailRegex.test(correo.value.trim())) {
                correo.style.borderColor = '#c0392b';
                valid = false;
            } else if (correo) {
                correo.style.borderColor = '';
            }

            if (!valid) {
                e.preventDefault();
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';
        });
    }
});