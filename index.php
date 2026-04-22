<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camara Genie Construction - Gestion</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>
                <i class="fas fa-building"></i>
                Camara Genie Construction
            </h1>
            <nav class="nav-menu">
                <button class="nav-btn active" onclick="showModule('vitres')">
                    <i class="fas fa-window-maximize"></i> Vitres
                </button>
                <button class="nav-btn" onclick="showModule('accessoires')">
                    <i class="fas fa-tools"></i> Accessoires
                </button>
                <button class="nav-btn" onclick="showModule('devis')">
                    <i class="fas fa-file-invoice"></i> Devis
                </button>
                <button class="nav-btn" onclick="showModule('factures-vitres')">
                    <i class="fas fa-receipt"></i> Factures Vitres
                </button>
                <button class="nav-btn" onclick="showModule('factures-accessoires')">
                    <i class="fas fa-shopping-cart"></i> Factures Accessoires
                </button>
                <button class="nav-btn" onclick="showModule('factures-constructions')">
                    <i class="fas fa-hard-hat"></i> Factures Constructions
                </button>
            </nav>
        </header>

        <!-- Module: Gestion des Vitres -->
        <div id="module-vitres" class="module active">
            <h2><i class="fas fa-window-maximize"></i> Gestion des Vitres</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-vitre')">
                <i class="fas fa-plus"></i> Nouvelle Vitre
            </button>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="search-vitre" placeholder="Rechercher une vitre..." onkeyup="searchVitre()">
            </div>
            
            <div class="table-container">
                <table id="table-vitres">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>Prix (FCFA)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- Module: Gestion des Accessoires -->
        <div id="module-accessoires" class="module">
            <h2><i class="fas fa-tools"></i> Gestion des Accessoires</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-accessoire')">
                <i class="fas fa-plus"></i> Nouvel Accessoire
            </button>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="search-accessoire" placeholder="Rechercher un accessoire..." onkeyup="searchAccessoire()">
            </div>
            
            <div class="table-container">
                <table id="table-accessoires">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>Prix (FCFA)</th>
                            <th>Stock Initial</th>
                            <th>Quantité Vendue</th>
                            <th>Restant</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- Module: Devis -->
        <div id="module-devis" class="module">
            <h2><i class="fas fa-file-invoice"></i> Devis</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-devis')">
                <i class="fas fa-plus"></i> Nouveau Devis
            </button>
            
            <div class="cards-grid" id="devis-list"></div>
        </div>

        <!-- Module: Factures Vitres -->
        <div id="module-factures-vitres" class="module">
            <h2><i class="fas fa-receipt"></i> Factures Vitres</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-facture-vitre')">
                <i class="fas fa-plus"></i> Nouvelle Facture Vitre
            </button>
            
            <div class="cards-grid" id="factures-vitres-list"></div>
        </div>

        <!-- Module: Factures Accessoires -->
        <div id="module-factures-accessoires" class="module">
            <h2><i class="fas fa-shopping-cart"></i> Factures Accessoires</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-facture-accessoire')">
                <i class="fas fa-plus"></i> Nouvelle Facture Accessoire
            </button>
            
            <div class="cards-grid" id="factures-accessoires-list"></div>
        </div>

        <!-- Module: Factures Constructions -->
        <div id="module-factures-constructions" class="module">
            <h2><i class="fas fa-hard-hat"></i> Factures Constructions</h2>
            
            <button class="btn btn-primary" onclick="openModal('modal-facture-construction')">
                <i class="fas fa-plus"></i> Nouvelle Facture Construction
            </button>
            
            <div class="cards-grid" id="factures-constructions-list"></div>
        </div>
    </div>

    <!-- Modal: Ajouter/Modifier Vitre -->
    <div id="modal-vitre" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-window-maximize"></i> <span id="vitre-title">Nouvelle Vitre</span></h3>
                <button class="modal-close" onclick="closeModal('modal-vitre')">&times;</button>
            </div>
            <form id="form-vitre">
                <input type="hidden" id="vitre-id">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Référence</label>
                        <input type="text" id="vitre-reference" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-align-left"></i> Désignation</label>
                        <input type="text" id="vitre-designation" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Prix (FCFA)</label>
                        <input type="number" id="vitre-prix" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        </div>
    </div>

    <!-- Modal: Ajouter/Modifier Accessoire -->
    <div id="modal-accessoire" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-tools"></i> <span id="accessoire-title">Nouvel Accessoire</span></h3>
                <button class="modal-close" onclick="closeModal('modal-accessoire')">&times;</button>
            </div>
            <form id="form-accessoire">
                <input type="hidden" id="accessoire-id">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Référence</label>
                        <input type="text" id="accessoire-reference" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-align-left"></i> Désignation</label>
                        <input type="text" id="accessoire-designation" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Prix (FCFA)</label>
                        <input type="number" id="accessoire-prix" min="0" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-boxes"></i> Stock Initial</label>
                        <input type="number" id="accessoire-stock" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        </div>
    </div>

    <!-- Modal: Devis -->
    <div id="modal-devis" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-invoice"></i> Nouveau Devis</h3>
                <button class="modal-close" onclick="closeModal('modal-devis')">&times;</button>
            </div>
            <form id="form-devis">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom du Client</label>
                        <input type="text" id="devis-nom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="devis-telephone" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" id="devis-date" required>
                    </div>
                </div>
                
                <table class="dynamic-table" id="devis-table">
                    <thead>
                        <tr>
                            <th>Désignation</th>
                            <th style="width: 100px;">Quantité</th>
                            <th style="width: 150px;">Prix Unitaire (FCFA)</th>
                            <th style="width: 150px;">Total (FCFA)</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                
                <button type="button" class="btn btn-info btn-sm" onclick="addDevisRow()" style="margin-top: 10px;">
                    <i class="fas fa-plus"></i> Ajouter une ligne
                </button>
                
                <div class="total-section">
                    <div class="total-amount" id="devis-total">0 FCFA</div>
                    <div class="total-letters" id="devis-total-lettres">Zéro FCFA</div>
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 20px;">
                    <i class="fas fa-save"></i> Enregistrer le Devis
                </button>
            </form>
        </div>
    </div>

    <!-- Modal: Facture Vitre -->
    <div id="modal-facture-vitre" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-receipt"></i> Nouvelle Facture Vitre</h3>
                <button class="modal-close" onclick="closeModal('modal-facture-vitre')">&times;</button>
            </div>
            <form id="form-facture-vitre">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom du Client</label>
                        <input type="text" id="fv-nom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="fv-telephone" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" id="fv-date" required>
                    </div>
                </div>
                
                <table class="dynamic-table" id="fv-table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th style="width: 80px;">Quantité</th>
                            <th style="width: 100px;">Prix Base</th>
                            <th style="width: 80px;">Long (m)</th>
                            <th style="width: 80px;">Larg (m)</th>
                            <th style="width: 120px;">Prix Unitaire</th>
                            <th style="width: 120px;">Total</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                
                <button type="button" class="btn btn-info btn-sm" onclick="addFVRow()" style="margin-top: 10px;">
                    <i class="fas fa-plus"></i> Ajouter une ligne
                </button>
                
                <div class="total-section">
                    <div class="total-amount" id="fv-total">0 FCFA</div>
                    <div class="total-letters" id="fv-total-lettres">Zéro FCFA</div>
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 20px;">
                    <i class="fas fa-save"></i> Enregistrer la Facture
                </button>
            </form>
        </div>
    </div>

    <!-- Modal: Facture Accessoire -->
    <div id="modal-facture-accessoire" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-shopping-cart"></i> Nouvelle Facture Accessoire</h3>
                <button class="modal-close" onclick="closeModal('modal-facture-accessoire')">&times;</button>
            </div>
            <form id="form-facture-accessoire">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom du Client</label>
                        <input type="text" id="fa-nom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="fa-telephone" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" id="fa-date" required>
                    </div>
                </div>
                
                <table class="dynamic-table" id="fa-table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th style="width: 80px;">Quantité</th>
                            <th style="width: 120px;">Prix Unitaire</th>
                            <th style="width: 120px;">Total</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                
                <button type="button" class="btn btn-info btn-sm" onclick="addFARow()" style="margin-top: 10px;">
                    <i class="fas fa-plus"></i> Ajouter une ligne
                </button>
                
                <div class="total-section">
                    <div class="total-amount" id="fa-total">0 FCFA</div>
                    <div class="total-letters" id="fa-total-lettres">Zéro FCFA</div>
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 20px;">
                    <i class="fas fa-save"></i> Enregistrer la Facture
                </button>
            </form>
        </div>
    </div>

    <!-- Modal: Facture Construction -->
    <div id="modal-facture-construction" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-hard-hat"></i> Nouvelle Facture Construction</h3>
                <button class="modal-close" onclick="closeModal('modal-facture-construction')">&times;</button>
            </div>
            <form id="form-facture-construction">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom du Client</label>
                        <input type="text" id="fc-nom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="fc-telephone" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" id="fc-date" required>
                    </div>
                </div>
                
                <table class="dynamic-table" id="fc-table">
                    <thead>
                        <tr>
                            <th>Désignation</th>
                            <th style="width: 100px;">Quantité</th>
                            <th style="width: 150px;">Prix Unitaire (FCFA)</th>
                            <th style="width: 150px;">Total (FCFA)</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                
                <button type="button" class="btn btn-info btn-sm" onclick="addFCRow()" style="margin-top: 10px;">
                    <i class="fas fa-plus"></i> Ajouter une ligne
                </button>
                
                <div class="total-section">
                    <div class="total-amount" id="fc-total">0 FCFA</div>
                    <div class="total-letters" id="fc-total-lettres">Zéro FCFA</div>
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 20px;">
                    <i class="fas fa-save"></i> Enregistrer la Facture
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
