// Fonction pour confirmer la suppression
function confirmDelete() {
    return confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.');
}

// Initialisation des tooltips Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    // Activer les tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Activer les popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Gestion des messages flash
    var alertList = document.querySelectorAll('.alert');
    alertList.forEach(function (alert) {
        var closeButton = alert.querySelector('.btn-close');
        if (closeButton) {
            closeButton.addEventListener('click', function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }
        // Masquer automatiquement après 5 secondes
        setTimeout(function() {
            if (alert && alert.style.opacity !== '0') {
                alert.style.opacity = '0';
                setTimeout(function() {
                    if (alert && alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });

    // Gestion des formulaires avec validation
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Mise à jour dynamique des totaux
    function updateTotal() {
        var total = 0;
        document.querySelectorAll('.row-total').forEach(function(element) {
            total += parseFloat(element.textContent) || 0;
        });
        document.getElementById('grand-total').textContent = total.toFixed(2);
    }

    // Si la page contient des éléments avec la classe row-total, on met à jour le total
    if (document.querySelector('.row-total')) {
        updateTotal();
    }

    // Gestion de l'affichage des onglets dans l'URL
    if (window.location.hash) {
        var tab = new bootstrap.Tab(document.querySelector('a[href="' + window.location.hash + '"]'));
        tab.show();
    }

    // Mise à jour de l'URL lors du changement d'onglet
    var tabElms = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabElms.forEach(function(tabEl) {
        tabEl.addEventListener('shown.bs.tab', function (e) {
            window.location.hash = e.target.getAttribute('href');
        });
    });

    // Initialisation des sélecteurs de date
    if (typeof flatpickr !== 'undefined') {
        flatpickr("[data-flatpickr]", {
            dateFormat: "Y-m-d",
            allowInput: true,
            locale: "fr"
        });
    }

    // Gestion de la recherche en temps réel
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            var filter = this.value.toLowerCase();
            var rows = document.querySelectorAll('#dataTable tbody tr');
            
            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // Gestion de la sélection de lignes dans les tableaux
    var selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }

    // Initialisation des menus déroulants
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });
});

// Fonction pour afficher une notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.role = 'alert';
    
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Supprimer la notification après 5 secondes
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// Fonction pour afficher un modal de confirmation
function showConfirmationModal(title, message, callback) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.tabIndex = '-1';
    modal.setAttribute('data-bs-backdrop', 'static');
    modal.setAttribute('data-bs-keyboard', 'false');
    
    modal.innerHTML = `
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">${title}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>${message}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirmButton">Confirmer</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();
    
    modal.querySelector('#confirmButton').addEventListener('click', function() {
        callback();
        modalInstance.hide();
    });
    
    modal.addEventListener('hidden.bs.modal', function() {
        modal.remove();
    });
}

// Fonction pour afficher un modal de chargement
function showLoadingModal(message = 'Chargement en cours...') {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.tabIndex = '-1';
    modal.setAttribute('data-bs-backdrop', 'static');
    modal.setAttribute('data-bs-keyboard', 'false');
    
    modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mb-0">${message}</p>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    const modalInstance = new bootstrap.Modal(modal, {
        backdrop: 'static',
        keyboard: false
    });
    
    modalInstance.show();
    
    return {
        hide: function() {
            modalInstance.hide();
            modal.remove();
        }
    };
}

// Fonction pour mettre à jour le compteur de caractères
function setupCharacterCounter(inputId, counterId, maxLength) {
    const input = document.getElementById(inputId);
    const counter = document.getElementById(counterId);
    
    if (input && counter) {
        input.addEventListener('input', function() {
            const remaining = maxLength - this.value.length;
            counter.textContent = remaining;
            
            if (remaining < 0) {
                counter.classList.add('text-danger');
                this.classList.add('is-invalid');
            } else {
                counter.classList.remove('text-danger');
                this.classList.remove('is-invalid');
            }
        });
    }
}

// Fonction pour formater les nombres avec séparateurs de milliers
function formatNumber(number, decimals = 2) {
    if (isNaN(number)) return '0';
    return parseFloat(number).toLocaleString('fr-FR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

// Fonction pour formater les dates
function formatDate(dateString, format = 'dd/MM/yyyy') {
    if (!dateString) return '';
    
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString;
    
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    
    return format
        .replace('dd', day)
        .replace('MM', month)
        .replace('yyyy', year);
}

// Fonction pour copier du texte dans le presse-papier
function copyToClipboard(text, elementId = null) {
    navigator.clipboard.writeText(text).then(function() {
        if (elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                const originalText = element.innerHTML;
                element.innerHTML = '<i class="fas fa-check"></i> Copié !';
                setTimeout(function() {
                    element.innerHTML = originalText;
                }, 2000);
            }
        }
        showNotification('Texte copié dans le presse-papier');
    }).catch(function(err) {
        console.error('Erreur lors de la copie: ', err);
        showNotification('Erreur lors de la copie', 'danger');
    });
}

// Fonction pour générer un mot de passe aléatoire
function generatePassword(length = 12) {
    const charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]\:;?><,./-=';
    let password = '';
    
    // Au moins une minuscule, une majuscule, un chiffre et un caractère spécial
    password += 'abcdefghijklmnopqrstuvwxyz'.charAt(Math.floor(Math.random() * 26));
    password += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.charAt(Math.floor(Math.random() * 26));
    password += '0123456789'.charAt(Math.floor(Math.random() * 10));
    password += '!@#$%^&*()_+~`|}{[]\\:;?><,./-='.charAt(Math.floor(Math.random() * 30));
    
    // Remplir le reste du mot de passe
    for (let i = password.length; i < length; i++) {
        password += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    
    // Mélanger le mot de passe
    return password.split('').sort(() => Math.random() - 0.5).join('');
}

// Fonction pour afficher un aperçu d'image avant téléchargement
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    const reader = new FileReader();
    
    reader.onloadend = function() {
        preview.src = reader.result;
        preview.style.display = 'block';
    }
    
    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

// Fonction pour basculer la visibilité du mot de passe
function togglePasswordVisibility(inputId, toggleId) {
    const passwordInput = document.getElementById(inputId);
    const toggleButton = document.getElementById(toggleId);
    
    if (passwordInput && toggleButton) {
        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Changer l'icône
            const icon = toggleButton.querySelector('i');
            if (icon) {
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            }
        });
    }
}

// Fonction pour initialiser les sélecteurs de couleur
function initColorPickers() {
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(function(input) {
        // Ajouter un aperçu de la couleur
        const preview = document.createElement('div');
        preview.className = 'color-preview';
        preview.style.display = 'inline-block';
        preview.style.width = '20px';
        preview.style.height = '20px';
        preview.style.borderRadius = '3px';
        preview.style.border = '1px solid #ced4da';
        preview.style.marginLeft = '10px';
        preview.style.verticalAlign = 'middle';
        preview.style.backgroundColor = input.value;
        
        input.style.verticalAlign = 'middle';
        input.style.width = '50px';
        input.style.height = '30px';
        input.style.padding = '0';
        input.style.border = 'none';
        input.style.borderRadius = '3px';
        input.style.overflow = 'hidden';
        
        input.parentNode.insertBefore(preview, input.nextSibling);
        
        input.addEventListener('input', function() {
            preview.style.backgroundColor = this.value;
        });
    });
}

// Fonction pour initialiser les tooltips personnalisés
function initCustomTooltips() {
    document.querySelectorAll('[data-custom-tooltip]').forEach(function(element) {
        const tooltipText = element.getAttribute('data-custom-tooltip');
        const tooltip = document.createElement('div');
        tooltip.className = 'custom-tooltip';
        tooltip.textContent = tooltipText;
        
        element.style.position = 'relative';
        element.style.display = 'inline-block';
        
        element.addEventListener('mouseenter', function() {
            document.body.appendChild(tooltip);
            
            const rect = element.getBoundingClientRect();
            tooltip.style.position = 'absolute';
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            tooltip.style.left = (rect.left + (element.offsetWidth - tooltip.offsetWidth) / 2) + 'px';
            tooltip.style.opacity = '1';
        });
        
        element.addEventListener('mouseleave', function() {
            tooltip.style.opacity = '0';
            setTimeout(function() {
                if (tooltip.parentNode) {
                    tooltip.parentNode.removeChild(tooltip);
                }
            }, 300);
        });
    });
}

// Initialisation des composants au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les tooltips personnalisés
    initCustomTooltips();
    
    // Initialiser les sélecteurs de couleur
    initColorPickers();
    
    // Initialiser les bascules de mot de passe
    togglePasswordVisibility('password', 'togglePassword');
    
    // Initialiser le compteur de caractères pour les zones de texte
    setupCharacterCounter('description', 'charCount', 500);
    
    // Désactiver la soumission des formulaires si des champs invalides existent
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
});
