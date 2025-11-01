// JavaScript para listagem de usuários
function openDeleteModal(btn) {
    var userId = btn.getAttribute('data-user-id');
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function submitDelete() {
    var userId = document.getElementById('deleteUserId').value;
    fetch('/users/remove/' + userId, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        }
    })
        .then(response => {
            if (response.ok) {
                window.location.reload();
            } else {
                alert('Erro ao excluir usuário.');
            }
        })
        .catch(() => alert('Erro de conexão.'));
}

// ====== FUNÇÕES PARA FORMULÁRIOS DE USUÁRIO ======

// Variável global para armazenar posição top original
var netflixLabelTop = '';

// Função removida - agora usando applyNetflixLabelAnimation com parâmetros

/**
 * Função para lidar com evento FOCUS
 * @param {HTMLElement} input - O elemento que recebeu focus
 */
function handleNetflixFocus(input) {
    var inputType = input.getAttribute('type');
    var tagName = input.tagName;

    // Converte todos os tipos de input que não são 'password' para 'text'
    if (tagName === 'INPUT' && inputType && inputType !== 'password' && inputType !== 'text') {
        inputType = 'text';
    }

    // Para INPUT: só processa text e password
    // Para SELECT e TEXTAREA: processa todos
    if ((tagName === 'INPUT' && ['text', 'password'].indexOf(inputType) !== -1) ||
        tagName === 'SELECT' ||
        tagName === 'TEXTAREA') {

        var labelElement = findNetflixLabel(input);

        if (labelElement) {
            // Salva posição original se houver estilo inline com 'top'
            var style = labelElement.getAttribute('style');
            if (style && style.indexOf('top') !== -1) {
                var topStart = style.indexOf('top') + 5;
                var topEnd = style.indexOf(';', topStart);
                if (topEnd === -1) topEnd = style.length;

                netflixLabelTop = style.substring(topStart, topEnd);

                // Remove a propriedade top do style
                var newStyle = style.substring(0, style.indexOf('top'));
                labelElement.setAttribute('style', newStyle);
            }

            // Adiciona classe min-label
            labelElement.classList.add('min-label');
        }
    }
}

/**
 * Função para lidar com evento BLUR
 * @param {HTMLElement} input - O elemento que perdeu focus
 */
function handleNetflixBlur(input) {
    // Só processa se o valor está vazio
    if (input.value === '') {
        var inputType = input.getAttribute('type');
        var tagName = input.tagName;

        // Converte todos os tipos de input que não são 'password' para 'text'
        if (tagName === 'INPUT' && inputType && inputType !== 'password' && inputType !== 'text') {
            inputType = 'text'; // Atualiza a variável local
        }

        // Para INPUT: só processa text e password
        // Para SELECT e TEXTAREA: processa todos
        if ((tagName === 'INPUT' && ['text', 'password'].indexOf(inputType) !== -1) ||
            tagName === 'SELECT' ||
            tagName === 'TEXTAREA') {

            var labelElement = findNetflixLabel(input);

            if (labelElement) {
                // Restaura a propriedade top se existia
                if (netflixLabelTop !== '') {
                    labelElement.style.top = netflixLabelTop;
                    netflixLabelTop = ''; // Reset para próximo uso
                }

                // Remove classe min-label
                labelElement.classList.remove('min-label');
            }
        }
    }
}

/**
 * Função para encontrar o label correto associado ao input
 * @param {HTMLElement} input - O elemento input/select/textarea
 * @returns {HTMLElement|null} - O elemento label encontrado ou null
 */
function findNetflixLabel(input) {
    var classe;

    // Primeiro: verifica se tem classes definidas e procura por classe que termina com "-js"
    if (input.className) {
        var classArray = input.className.split(/\s+/);

        for (var i = 0; i < classArray.length; i++) {
            if (classArray[i].indexOf('-js') !== -1) {
                classe = document.querySelectorAll('.' + classArray[i]);
                break;
            }
        }
    }

    // Se encontrou classe com "-js", procura o label pelo ID
    if (classe) {
        var id;

        // Procura pelo input correto na lista de elementos com a classe
        for (var j = 0; j < classe.length; j++) {
            id = classe[j].getAttribute('id');
            if (id === input.getAttribute('id')) {
                break;
            }
        }

        // Retorna o label usando padrão #label-{inputId}
        return document.getElementById('label-' + id);

    } else {
        // Fallback: usa label[for] baseado no name ou id do input
        var inputName = input.getAttribute('name') || input.getAttribute('id');
        if (inputName) {
            return document.querySelector('label[for="' + inputName + '"]');
        }
    }

    return null;
}


/**
 * Função principal para animação Netflix nos labels (com parâmetros)
 * @param {HTMLElement} element - O elemento HTML (input, select, textarea) que disparou o evento
 * @param {string} eventType - Tipo de evento: 'focus' ou 'blur'
 */
function applyNetflixLabelAnimation(element, eventType) {
    // Verifica se não está disabled ou readonly
    if (!element.hasAttribute('disabled') && !element.hasAttribute('readonly')) {

        if (eventType === 'focus') {
            handleNetflixFocus(element);
        } else if (eventType === 'blur') {
            handleNetflixBlur(element);
        }
    }
}

// Validação de confirmação de senha com visual moderno
function setupPasswordValidation() {
    const passwordConfirm = document.getElementById('password_confirm');
    if (passwordConfirm) {
        passwordConfirm.addEventListener('blur', function () {
            const password = document.getElementById('password').value;
            const confirm = this.value;

            if (password && confirm && password !== confirm) {
                this.setCustomValidity('As senhas não coincidem');
                this.classList.add('error');
                this.classList.remove('success');
            } else if (password && confirm && password === confirm) {
                this.setCustomValidity('');
                this.classList.remove('error');
                this.classList.add('success');
            } else {
                this.setCustomValidity('');
                this.classList.remove('error', 'success');
            }
        });
    }
}

// Máscara para documento com validação visual
function setupDocumentMask() {
    const documentInput = document.getElementById('document');
    if (documentInput) {
        documentInput.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '');

            if (value.length <= 11) {
                // CPF: 000.000.000-00
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            } else {
                // CNPJ: 00.000.000/0001-00
                value = value.replace(/(\d{2})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1/$2');
                value = value.replace(/(\d{4})(\d{1,2})$/, '$1-$2');
            }

            this.value = value;

            // Validação visual do documento
            const cleanDoc = value.replace(/\D/g, '');
            if (cleanDoc.length === 11 || cleanDoc.length === 14) {
                this.classList.remove('error');
                this.classList.add('success');
            } else if (cleanDoc.length > 0) {
                this.classList.add('error');
                this.classList.remove('success');
            } else {
                this.classList.remove('error', 'success');
            }
        });
    }
}

// Validação de e-mail em tempo real
function setupEmailValidation() {
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('input', function () {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && emailRegex.test(this.value)) {
                this.classList.remove('error');
                this.classList.add('success');
            } else if (this.value) {
                this.classList.add('error');
                this.classList.remove('success');
            } else {
                this.classList.remove('error', 'success');
            }
        });
    }
}

// Validação de senha específica para edição (opcional)
function setupEditPasswordValidation() {
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('password_confirm');

    if (!passwordField || !confirmField) return;

    // Validação de confirmação de senha (apenas se preenchido) com visual moderno
    confirmField.addEventListener('blur', function () {
        const password = passwordField.value;
        const confirm = this.value;

        if (password || confirm) {
            if (password !== confirm) {
                this.setCustomValidity('As senhas não coincidem');
                this.classList.add('error');
                this.classList.remove('success');
            } else {
                this.setCustomValidity('');
                this.classList.remove('error');
                this.classList.add('success');
            }
        } else {
            this.setCustomValidity('');
            this.classList.remove('error', 'success');
        }
    });

    // Se digitar nova senha, confirmar senha torna-se obrigatória
    passwordField.addEventListener('input', function () {
        if (this.value) {
            confirmField.setAttribute('required', 'required');
            this.classList.remove('error');
            this.classList.add('success');
        } else {
            confirmField.removeAttribute('required');
            confirmField.value = '';
            confirmField.classList.remove('error', 'success');
            this.classList.remove('error', 'success');
        }
    });
}