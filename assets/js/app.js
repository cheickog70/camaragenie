// Application JavaScript pour Camara Genie Construction

let vitres = [];
let accessoires = [];
let currentVitreId = null;
let currentAccessoireId = null;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    loadVitres();
    loadAccessoires();
    loadDevis();
    loadFacturesVitres();
    loadFacturesAccessoires();
    loadFacturesConstructions();
    
    // Set today's date for all date inputs
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.value = today;
    });
});

// Navigation entre modules
function showModule(moduleName) {
    document.querySelectorAll('.module').forEach(m => m.classList.remove('active'));
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
    
    document.getElementById('module-' + moduleName).classList.add('active');
    event.target.closest('.nav-btn').classList.add('active');
}

// Gestion des modals
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
    
    // Reset forms when opening new modal
    if (modalId === 'modal-devis') {
        document.getElementById('devis-table').querySelectorAll('tbody tr').forEach(r => r.remove());
        addDevisRow();
        updateDevisTotal();
    } else if (modalId === 'modal-facture-vitre') {
        document.getElementById('fv-table').querySelectorAll('tbody tr').forEach(r => r.remove());
        addFVRow();
        updateFVTotal();
    } else if (modalId === 'modal-facture-accessoire') {
        document.getElementById('fa-table').querySelectorAll('tbody tr').forEach(r => r.remove());
        addFARow();
        updateFATotal();
    } else if (modalId === 'modal-facture-construction') {
        document.getElementById('fc-table').querySelectorAll('tbody tr').forEach(r => r.remove());
        addFCRow();
        updateFCTotal();
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
    // Reset form
    const form = document.querySelector('#' + modalId + ' form');
    if (form) form.reset();
}

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
}

// ==================== GESTION DES VITRES ====================

async function loadVitres() {
    try {
        const response = await fetch('api.php?action=get_vitres');
        const result = await response.json();
        if (result.success) {
            vitres = result.data;
            renderVitres(vitres);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderVitres(data) {
    const tbody = document.querySelector('#table-vitres tbody');
    tbody.innerHTML = '';
    
    data.forEach(vitre => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${vitre.reference}</strong></td>
            <td>${vitre.designation}</td>
            <td>${formatAmount(vitre.prix)}</td>
            <td>
                <button class="btn btn-warning btn-sm" onclick="editVitre('${vitre.id}')">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteVitre('${vitre.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function searchVitre() {
    const term = document.getElementById('search-vitre').value.toLowerCase();
    const filtered = vitres.filter(v => 
        v.reference.toLowerCase().includes(term) || 
        v.designation.toLowerCase().includes(term)
    );
    renderVitres(filtered);
}

document.getElementById('form-vitre').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('vitre-id').value;
    const data = {
        reference: document.getElementById('vitre-reference').value,
        designation: document.getElementById('vitre-designation').value,
        prix: document.getElementById('vitre-prix').value
    };
    
    if (id) data.id = id;
    
    const action = id ? 'update_vitre' : 'add_vitre';
    
    try {
        const response = await fetch(`api.php?action=${action}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            closeModal('modal-vitre');
            loadVitres();
        } else {
            alert('Erreur: ' + result.message);
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

function editVitre(id) {
    const vitre = vitres.find(v => v.id === id);
    if (vitre) {
        document.getElementById('vitre-id').value = vitre.id;
        document.getElementById('vitre-reference').value = vitre.reference;
        document.getElementById('vitre-designation').value = vitre.designation;
        document.getElementById('vitre-prix').value = vitre.prix;
        document.getElementById('vitre-title').textContent = 'Modifier Vitre';
        openModal('modal-vitre');
    }
}

async function deleteVitre(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette vitre ?')) return;
    
    try {
        const response = await fetch('api.php?action=delete_vitre', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            loadVitres();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
}

// ==================== GESTION DES ACCESSOIRES ====================

async function loadAccessoires() {
    try {
        const response = await fetch('api.php?action=get_accessoires');
        const result = await response.json();
        if (result.success) {
            accessoires = result.data;
            renderAccessoires(accessoires);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderAccessoires(data) {
    const tbody = document.querySelector('#table-accessoires tbody');
    tbody.innerHTML = '';
    
    data.forEach(acc => {
        const vendu = acc.quantite_vendue || 0;
        const restant = acc.stock_initial - vendu;
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><strong>${acc.reference}</strong></td>
            <td>${acc.designation}</td>
            <td>${formatAmount(acc.prix)}</td>
            <td>${acc.stock_initial}</td>
            <td>
                <input type="number" value="${vendu}" min="0" max="${acc.stock_initial}" 
                       onchange="updateStock('${acc.id}', this.value)" 
                       style="width: 80px; padding: 5px;">
            </td>
            <td style="color: ${restant < 10 ? 'red' : 'green'}; font-weight: bold;">${restant}</td>
            <td>
                <button class="btn btn-warning btn-sm" onclick="editAccessoire('${acc.id}')">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteAccessoire('${acc.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

async function updateStock(id, quantite) {
    try {
        const response = await fetch('api.php?action=update_stock', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id, quantite_vendue: quantite})
        });
        const result = await response.json();
        
        if (result.success) {
            loadAccessoires();
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function searchAccessoire() {
    const term = document.getElementById('search-accessoire').value.toLowerCase();
    const filtered = accessoires.filter(a => 
        a.reference.toLowerCase().includes(term) || 
        a.designation.toLowerCase().includes(term)
    );
    renderAccessoires(filtered);
}

document.getElementById('form-accessoire').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('accessoire-id').value;
    const data = {
        reference: document.getElementById('accessoire-reference').value,
        designation: document.getElementById('accessoire-designation').value,
        prix: document.getElementById('accessoire-prix').value,
        stock_initial: document.getElementById('accessoire-stock').value
    };
    
    if (id) data.id = id;
    
    const action = id ? 'update_accessoire' : 'add_accessoire';
    
    try {
        const response = await fetch(`api.php?action=${action}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            closeModal('modal-accessoire');
            loadAccessoires();
        } else {
            alert('Erreur: ' + result.message);
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

function editAccessoire(id) {
    const acc = accessoires.find(a => a.id === id);
    if (acc) {
        document.getElementById('accessoire-id').value = acc.id;
        document.getElementById('accessoire-reference').value = acc.reference;
        document.getElementById('accessoire-designation').value = acc.designation;
        document.getElementById('accessoire-prix').value = acc.prix;
        document.getElementById('accessoire-stock').value = acc.stock_initial;
        document.getElementById('accessoire-title').textContent = 'Modifier Accessoire';
        openModal('modal-accessoire');
    }
}

async function deleteAccessoire(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cet accessoire ?')) return;
    
    try {
        const response = await fetch('api.php?action=delete_accessoire', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            loadAccessoires();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
}

// ==================== DEVIS ====================

async function loadDevis() {
    try {
        const response = await fetch('api_documents.php?action=get_devis');
        const result = await response.json();
        if (result.success) {
            renderDevis(result.data);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderDevis(data) {
    const container = document.getElementById('devis-list');
    container.innerHTML = '';
    
    data.forEach(devis => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <div class="card-header">
                <span class="card-title">${devis.numero}</span>
                <small>${formatDate(devis.date)}</small>
            </div>
            <div class="card-body">
                <p><strong>Client:</strong> ${devis.nom}</p>
                <p><strong>Téléphone:</strong> ${devis.telephone}</p>
                <p><strong>Total:</strong> ${formatAmount(devis.total)}</p>
                <p><small>${devis.lignes.length} ligne(s)</small></p>
            </div>
            <div class="card-actions">
                <button class="btn btn-info btn-sm" onclick="printDevis('${devis.id}')">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteDevis('${devis.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(card);
    });
}

function addDevisRow() {
    const tbody = document.querySelector('#devis-table tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="row-designation" required></td>
        <td><input type="number" class="row-quantite" value="1" min="1" onchange="updateDevisTotal()"></td>
        <td><input type="number" class="row-prix" value="0" min="0" onchange="updateDevisTotal()"></td>
        <td class="row-total">0 FCFA</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    updateDevisTotal();
}

function updateDevisTotal() {
    let total = 0;
    document.querySelectorAll('#devis-table tbody tr').forEach(row => {
        const quantite = parseFloat(row.querySelector('.row-quantite').value) || 0;
        const prix = parseFloat(row.querySelector('.row-prix').value) || 0;
        const rowTotal = quantite * prix;
        row.querySelector('.row-total').textContent = formatAmount(rowTotal);
        total += rowTotal;
    });
    
    document.getElementById('devis-total').textContent = formatAmount(total);
    document.getElementById('devis-total-lettres').textContent = numberToLetters(Math.floor(total)) + ' FCFA';
}

document.getElementById('form-devis').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const lignes = [];
    document.querySelectorAll('#devis-table tbody tr').forEach(row => {
        lignes.push({
            designation: row.querySelector('.row-designation').value,
            quantite: parseInt(row.querySelector('.row-quantite').value),
            prix_unitaire: parseInt(row.querySelector('.row-prix').value),
            total: parseInt(row.querySelector('.row-quantite').value) * parseInt(row.querySelector('.row-prix').value)
        });
    });
    
    const data = {
        nom: document.getElementById('devis-nom').value,
        telephone: document.getElementById('devis-telephone').value,
        date: document.getElementById('devis-date').value,
        lignes: lignes,
        total: Math.floor(lignes.reduce((sum, l) => sum + l.total, 0))
    };
    
    try {
        const response = await fetch('api_documents.php?action=add_devis', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert('Devis enregistré avec succès! Numéro: ' + result.numero);
            closeModal('modal-devis');
            loadDevis();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

async function deleteDevis(id) {
    if (!confirm('Supprimer ce devis ?')) return;
    
    try {
        await fetch('api_documents.php?action=delete_devis', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        loadDevis();
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function printDevis(id) {
    window.open(`print.php?type=devis&id=${id}`, '_blank');
}

// ==================== FACTURES VITRES ====================

async function loadFacturesVitres() {
    try {
        const response = await fetch('api_documents.php?action=get_factures_vitres');
        const result = await response.json();
        if (result.success) {
            renderFacturesVitres(result.data);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderFacturesVitres(data) {
    const container = document.getElementById('factures-vitres-list');
    container.innerHTML = '';
    
    data.forEach(facture => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <div class="card-header">
                <span class="card-title">${facture.numero}</span>
                <small>${formatDate(facture.date)}</small>
            </div>
            <div class="card-body">
                <p><strong>Client:</strong> ${facture.nom}</p>
                <p><strong>Téléphone:</strong> ${facture.telephone}</p>
                <p><strong>Total:</strong> ${formatAmount(facture.total)}</p>
            </div>
            <div class="card-actions">
                <button class="btn btn-info btn-sm" onclick="printFacture('fv', '${facture.id}')">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteFacture('fv', '${facture.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(card);
    });
}

function addFVRow() {
    const tbody = document.querySelector('#fv-table tbody');
    const tr = document.createElement('tr');
    
    let options = '<option value="">Sélectionner...</option>';
    vitres.forEach(v => {
        options += `<option value="${v.id}" data-ref="${v.reference}" data-des="${v.designation}" data-prix="${v.prix}">${v.reference} - ${v.designation}</option>`;
    });
    
    tr.innerHTML = `
        <td><select class="row-reference" onchange="fvSelectRef(this)">${options}</select></td>
        <td><input type="text" class="row-designation" readonly></td>
        <td><input type="number" class="row-quantite" value="1" min="1" onchange="updateFVTotal()"></td>
        <td><input type="number" class="row-prix-base" readonly></td>
        <td><input type="number" class="row-long" value="1" step="0.01" min="0" onchange="updateFVTotal()"></td>
        <td><input type="number" class="row-larg" value="1" step="0.01" min="0" onchange="updateFVTotal()"></td>
        <td class="row-prix-unitaire">0 FCFA</td>
        <td class="row-total">0 FCFA</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function fvSelectRef(select) {
    const option = select.options[select.selectedIndex];
    const row = select.closest('tr');
    row.querySelector('.row-designation').value = option.dataset.des || '';
    row.querySelector('.row-prix-base').value = option.dataset.prix || 0;
    updateFVTotal();
}

function updateFVTotal() {
    let total = 0;
    document.querySelectorAll('#fv-table tbody tr').forEach(row => {
        const quantite = parseFloat(row.querySelector('.row-quantite').value) || 0;
        const prixBase = parseFloat(row.querySelector('.row-prix-base').value) || 0;
        const long = parseFloat(row.querySelector('.row-long').value) || 0;
        const larg = parseFloat(row.querySelector('.row-larg').value) || 0;
        
        const prixUnitaire = Math.floor(prixBase * long * larg);
        const rowTotal = prixUnitaire * quantite;
        
        row.querySelector('.row-prix-unitaire').textContent = formatAmount(prixUnitaire);
        row.querySelector('.row-total').textContent = formatAmount(rowTotal);
        total += rowTotal;
    });
    
    document.getElementById('fv-total').textContent = formatAmount(total);
    document.getElementById('fv-total-lettres').textContent = numberToLetters(Math.floor(total)) + ' FCFA';
}

document.getElementById('form-facture-vitre').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const lignes = [];
    document.querySelectorAll('#fv-table tbody tr').forEach(row => {
        const prixBase = parseFloat(row.querySelector('.row-prix-base').value) || 0;
        const long = parseFloat(row.querySelector('.row-long').value) || 0;
        const larg = parseFloat(row.querySelector('.row-larg').value) || 0;
        const quantite = parseInt(row.querySelector('.row-quantite').value) || 0;
        const prixUnitaire = Math.floor(prixBase * long * larg);
        
        lignes.push({
            reference: row.querySelector('.row-reference').options[row.querySelector('.row-reference').selectedIndex].dataset.ref || '',
            designation: row.querySelector('.row-designation').value,
            quantite: quantite,
            prix_base: prixBase,
            long: long,
            larg: larg,
            prix_unitaire: prixUnitaire,
            total: prixUnitaire * quantite
        });
    });
    
    const data = {
        nom: document.getElementById('fv-nom').value,
        telephone: document.getElementById('fv-telephone').value,
        date: document.getElementById('fv-date').value,
        lignes: lignes,
        total: Math.floor(lignes.reduce((sum, l) => sum + l.total, 0))
    };
    
    try {
        const response = await fetch('api_documents.php?action=add_facture_vitre', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert('Facture enregistrée! Numéro: ' + result.numero);
            closeModal('modal-facture-vitre');
            loadFacturesVitres();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

// ==================== FACTURES ACCESSOIRES ====================

async function loadFacturesAccessoires() {
    try {
        const response = await fetch('api_documents.php?action=get_factures_accessoires');
        const result = await response.json();
        if (result.success) {
            renderFacturesAccessoires(result.data);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderFacturesAccessoires(data) {
    const container = document.getElementById('factures-accessoires-list');
    container.innerHTML = '';
    
    data.forEach(facture => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <div class="card-header">
                <span class="card-title">${facture.numero}</span>
                <small>${formatDate(facture.date)}</small>
            </div>
            <div class="card-body">
                <p><strong>Client:</strong> ${facture.nom}</p>
                <p><strong>Téléphone:</strong> ${facture.telephone}</p>
                <p><strong>Total:</strong> ${formatAmount(facture.total)}</p>
            </div>
            <div class="card-actions">
                <button class="btn btn-info btn-sm" onclick="printFacture('fa', '${facture.id}')">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteFacture('fa', '${facture.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(card);
    });
}

function addFARow() {
    const tbody = document.querySelector('#fa-table tbody');
    const tr = document.createElement('tr');
    
    let options = '<option value="">Sélectionner...</option>';
    accessoires.forEach(a => {
        options += `<option value="${a.id}" data-ref="${a.reference}" data-des="${a.designation}" data-prix="${a.prix}">${a.reference} - ${a.designation}</option>`;
    });
    
    tr.innerHTML = `
        <td><select class="row-reference" onchange="faSelectRef(this)">${options}</select></td>
        <td><input type="text" class="row-designation" readonly></td>
        <td><input type="number" class="row-quantite" value="1" min="1" onchange="updateFATotal()"></td>
        <td><input type="number" class="row-prix" readonly></td>
        <td class="row-total">0 FCFA</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function faSelectRef(select) {
    const option = select.options[select.selectedIndex];
    const row = select.closest('tr');
    row.querySelector('.row-designation').value = option.dataset.des || '';
    row.querySelector('.row-prix').value = option.dataset.prix || 0;
    updateFATotal();
}

function updateFATotal() {
    let total = 0;
    document.querySelectorAll('#fa-table tbody tr').forEach(row => {
        const quantite = parseFloat(row.querySelector('.row-quantite').value) || 0;
        const prix = parseFloat(row.querySelector('.row-prix').value) || 0;
        const rowTotal = quantite * prix;
        row.querySelector('.row-total').textContent = formatAmount(rowTotal);
        total += rowTotal;
    });
    
    document.getElementById('fa-total').textContent = formatAmount(total);
    document.getElementById('fa-total-lettres').textContent = numberToLetters(Math.floor(total)) + ' FCFA';
}

document.getElementById('form-facture-accessoire').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const lignes = [];
    document.querySelectorAll('#fa-table tbody tr').forEach(row => {
        lignes.push({
            reference: row.querySelector('.row-reference').options[row.querySelector('.row-reference').selectedIndex].dataset.ref || '',
            designation: row.querySelector('.row-designation').value,
            quantite: parseInt(row.querySelector('.row-quantite').value),
            prix_unitaire: parseInt(row.querySelector('.row-prix').value),
            total: parseInt(row.querySelector('.row-quantite').value) * parseInt(row.querySelector('.row-prix').value)
        });
    });
    
    const data = {
        nom: document.getElementById('fa-nom').value,
        telephone: document.getElementById('fa-telephone').value,
        date: document.getElementById('fa-date').value,
        lignes: lignes,
        total: Math.floor(lignes.reduce((sum, l) => sum + l.total, 0))
    };
    
    try {
        const response = await fetch('api_documents.php?action=add_facture_accessoire', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert('Facture enregistrée! Numéro: ' + result.numero);
            closeModal('modal-facture-accessoire');
            loadFacturesAccessoires();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

// ==================== FACTURES CONSTRUCTIONS ====================

async function loadFacturesConstructions() {
    try {
        const response = await fetch('api_documents.php?action=get_factures_constructions');
        const result = await response.json();
        if (result.success) {
            renderFacturesConstructions(result.data);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function renderFacturesConstructions(data) {
    const container = document.getElementById('factures-constructions-list');
    container.innerHTML = '';
    
    data.forEach(facture => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <div class="card-header">
                <span class="card-title">${facture.numero}</span>
                <small>${formatDate(facture.date)}</small>
            </div>
            <div class="card-body">
                <p><strong>Client:</strong> ${facture.nom}</p>
                <p><strong>Téléphone:</strong> ${facture.telephone}</p>
                <p><strong>Total:</strong> ${formatAmount(facture.total)}</p>
            </div>
            <div class="card-actions">
                <button class="btn btn-info btn-sm" onclick="printFacture('fc', '${facture.id}')">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteFacture('fc', '${facture.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(card);
    });
}

function addFCRow() {
    const tbody = document.querySelector('#fc-table tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="row-designation" required></td>
        <td><input type="number" class="row-quantite" value="1" min="1" onchange="updateFCTotal()"></td>
        <td><input type="number" class="row-prix" value="0" min="0" onchange="updateFCTotal()"></td>
        <td class="row-total">0 FCFA</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    updateFCTotal();
}

function updateFCTotal() {
    let total = 0;
    document.querySelectorAll('#fc-table tbody tr').forEach(row => {
        const quantite = parseFloat(row.querySelector('.row-quantite').value) || 0;
        const prix = parseFloat(row.querySelector('.row-prix').value) || 0;
        const rowTotal = quantite * prix;
        row.querySelector('.row-total').textContent = formatAmount(rowTotal);
        total += rowTotal;
    });
    
    document.getElementById('fc-total').textContent = formatAmount(total);
    document.getElementById('fc-total-lettres').textContent = numberToLetters(Math.floor(total)) + ' FCFA';
}

document.getElementById('form-facture-construction').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const lignes = [];
    document.querySelectorAll('#fc-table tbody tr').forEach(row => {
        lignes.push({
            designation: row.querySelector('.row-designation').value,
            quantite: parseInt(row.querySelector('.row-quantite').value),
            prix_unitaire: parseInt(row.querySelector('.row-prix').value),
            total: parseInt(row.querySelector('.row-quantite').value) * parseInt(row.querySelector('.row-prix').value)
        });
    });
    
    const data = {
        nom: document.getElementById('fc-nom').value,
        telephone: document.getElementById('fc-telephone').value,
        date: document.getElementById('fc-date').value,
        lignes: lignes,
        total: Math.floor(lignes.reduce((sum, l) => sum + l.total, 0))
    };
    
    try {
        const response = await fetch('api_documents.php?action=add_facture_construction', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if (result.success) {
            alert('Facture enregistrée! Numéro: ' + result.numero);
            closeModal('modal-facture-construction');
            loadFacturesConstructions();
        }
    } catch (error) {
        alert('Erreur de connexion');
    }
});

// ==================== FONCTIONS UTILITAIRES ====================

function removeRow(btn) {
    const tbody = btn.closest('tbody');
    if (tbody.children.length > 1) {
        btn.closest('tr').remove();
        // Update totals based on which table
        if (tbody.closest('table').id === 'devis-table') updateDevisTotal();
        else if (tbody.closest('table').id === 'fv-table') updateFVTotal();
        else if (tbody.closest('table').id === 'fa-table') updateFATotal();
        else if (tbody.closest('table').id === 'fc-table') updateFCTotal();
    } else {
        alert('Au moins une ligne est requise');
    }
}

function formatAmount(amount) {
    return Math.floor(amount).toLocaleString('fr-FR') + ' FCFA';
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('fr-FR');
}

function numberToLetters(number) {
    const units = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
    const teens = ['dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
    const tens = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];
    
    if (number === 0) return 'Zéro';
    if (number < 0) return 'Moins ' + numberToLetters(-number);
    
    let result = '';
    
    // Millions
    if (number >= 1000000) {
        const millions = Math.floor(number / 1000000);
        if (millions > 1) {
            result += numberToLetters(millions) + ' millions ';
        } else {
            result += 'un million ';
        }
        number %= 1000000;
    }
    
    // Milliers
    if (number >= 1000) {
        const thousands = Math.floor(number / 1000);
        if (thousands === 1) {
            result += 'mille ';
        } else {
            result += numberToLetters(thousands) + ' mille ';
        }
        number %= 1000;
    }
    
    // Centaines
    if (number >= 100) {
        const hundreds = Math.floor(number / 100);
        if (hundreds === 1) {
            result += 'cent ';
        } else {
            result += units[hundreds] + ' cent' + (number % 100 === 0 && hundreds > 1 ? 's ' : ' ');
        }
        number %= 100;
    }
    
    // Dizaines et unités
    if (number > 0) {
        if (number < 10) {
            result += units[number];
        } else if (number < 20) {
            result += teens[number - 10];
        } else if (number < 70) {
            const ten = Math.floor(number / 10);
            const unit = number % 10;
            if (unit === 0) {
                result += tens[ten] + (ten === 8 ? 's' : '');
            } else if (unit === 1 && ten !== 8) {
                result += tens[ten] + '-et-un';
            } else {
                result += tens[ten] + '-' + units[unit];
            }
        } else if (number < 80) {
            const unit = number % 10;
            if (unit === 0) {
                result += 'soixante-dix';
            } else {
                result += 'soixante-' + teens[unit];
            }
        } else if (number < 90) {
            const unit = number % 10;
            if (unit === 0) {
                result += 'quatre-vingts';
            } else {
                result += 'quatre-vingt-' + units[unit];
            }
        } else {
            const unit = number % 10;
            if (unit === 0) {
                result += 'quatre-vingt-dix';
            } else {
                result += 'quatre-vingt-' + teens[unit];
            }
        }
    }
    
    return result.trim().charAt(0).toUpperCase() + result.trim().slice(1);
}

async function deleteFacture(type, id) {
    if (!confirm('Supprimer cette facture ?')) return;
    
    const actions = {
        'fv': 'delete_facture_vitre',
        'fa': 'delete_facture_accessoire',
        'fc': 'delete_facture_construction'
    };
    
    try {
        await fetch(`api_documents.php?action=${actions[type]}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        
        if (type === 'fv') loadFacturesVitres();
        else if (type === 'fa') loadFacturesAccessoires();
        else if (type === 'fc') loadFacturesConstructions();
    } catch (error) {
        console.error('Erreur:', error);
    }
}

function printFacture(type, id) {
    window.open(`print.php?type=${type}&id=${id}`, '_blank');
}
