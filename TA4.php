<?php
session_start();

// Inisialisasi session untuk menyimpan kontak
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// Inisialisasi session untuk ID counter
if (!isset($_SESSION['next_id'])) {
    $_SESSION['next_id'] = 1;
}

$errors = [];
$success = '';
$editMode = false;
$editData = [];

// Proses Form (Tambah/Edit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        // Validasi Nama
        if (empty($_POST["nama"])) {
            $errors[] = "Nama harus diisi";
        } else {
            $nama = trim($_POST["nama"]);
            if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
                $errors[] = "Nama hanya boleh mengandung huruf dan spasi";
            }
        }

        // Validasi Email
        if (empty($_POST["email"])) {
            $errors[] = "Email harus diisi";
        } else {
            $email = trim($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email tidak valid";
            }
        }

        // Validasi Telepon
        if (empty($_POST["telepon"])) {
            $errors[] = "Telepon harus diisi";
        } else {
            $telepon = trim($_POST["telepon"]);
            if (!preg_match("/^[0-9+\-\s()]+$/", $telepon)) {
                $errors[] = "Format telepon tidak valid";
            }
        }

        // Validasi Alamat
        $alamat = trim($_POST["alamat"] ?? '');

        // Jika tidak ada error, simpan kontak
        if (empty($errors)) {
            $newContact = [
                'id' => $_SESSION['next_id']++,
                'nama' => htmlspecialchars($nama),
                'email' => htmlspecialchars($email),
                'telepon' => htmlspecialchars($telepon),
                'alamat' => htmlspecialchars($alamat),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $_SESSION['contacts'][] = $newContact;
            $success = "Kontak berhasil ditambahkan!";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        
        // Validasi sama seperti add
        if (empty($_POST["nama"])) {
            $errors[] = "Nama harus diisi";
        } else {
            $nama = trim($_POST["nama"]);
            if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
                $errors[] = "Nama hanya boleh mengandung huruf dan spasi";
            }
        }

        if (empty($_POST["email"])) {
            $errors[] = "Email harus diisi";
        } else {
            $email = trim($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email tidak valid";
            }
        }

        if (empty($_POST["telepon"])) {
            $errors[] = "Telepon harus diisi";
        } else {
            $telepon = trim($_POST["telepon"]);
            if (!preg_match("/^[0-9+\-\s()]+$/", $telepon)) {
                $errors[] = "Format telepon tidak valid";
            }
        }

        $alamat = trim($_POST["alamat"] ?? '');

        if (empty($errors)) {
            foreach ($_SESSION['contacts'] as $key => $contact) {
                if ($contact['id'] == $id) {
                    $_SESSION['contacts'][$key]['nama'] = htmlspecialchars($nama);
                    $_SESSION['contacts'][$key]['email'] = htmlspecialchars($email);
                    $_SESSION['contacts'][$key]['telepon'] = htmlspecialchars($telepon);
                    $_SESSION['contacts'][$key]['alamat'] = htmlspecialchars($alamat);
                    $success = "Kontak berhasil diupdate!";
                    break;
                }
            }
        }
    }
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    foreach ($_SESSION['contacts'] as $key => $contact) {
        if ($contact['id'] == $deleteId) {
            unset($_SESSION['contacts'][$key]);
            $_SESSION['contacts'] = array_values($_SESSION['contacts']); // Re-index array
            $success = "Kontak berhasil dihapus!";
            break;
        }
    }
}

// Proses Edit Mode
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($_SESSION['contacts'] as $contact) {
        if ($contact['id'] == $editId) {
            $editMode = true;
            $editData = $contact;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kontak</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .session-info {
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            font-size: 0.9em;
        }
        
        .content {
            padding: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }
        
        .alert-success {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .form-section h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .contacts-section h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .contact-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .contact-card:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
            transform: translateY(-5px);
        }
        
        .contact-card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .contact-info {
            margin-bottom: 10px;
        }
        
        .contact-info strong {
            color: #555;
            display: inline-block;
            width: 80px;
        }
        
        .contact-actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
        }
        
        .btn-small {
            padding: 8px 16px;
            font-size: 0.9em;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #000;
        }
        
        .btn-edit:hover {
            background: #ffb300;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4em;
            margin-bottom: 20px;
        }
        
        .contact-date {
            font-size: 0.85em;
            color: #999;
            margin-top: 10px;
        }
        
        .btn-clear {
            background: #dc3545;
            color: white;
            float: right;
        }
        
        .btn-clear:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📱 Sistem Manajemen Kontak</h1>
            <p>Kelola kontak Anda dengan mudah dan efisien</p>
            <div class="session-info">
                <strong>Session ID:</strong> <?php echo session_id(); ?> | 
                <strong>Total Kontak:</strong> <?php echo count($_SESSION['contacts']); ?>
                <?php if (!empty($_SESSION['contacts'])): ?>
                    <a href="clear-session.php" class="btn btn-clear btn-small" 
                       onclick="return confirm('Yakin ingin menghapus semua kontak?');">
                        Hapus Semua Kontak
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="content">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>❌ Error:</strong>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <strong>✅ Sukses:</strong> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-section">
                <h2><?php echo $editMode ? '✏️ Edit Kontak' : '➕ Tambah Kontak Baru'; ?></h2>
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <input type="hidden" name="action" value="<?php echo $editMode ? 'edit' : 'add'; ?>">
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap: *</label>
                        <input type="text" id="nama" name="nama" 
                               value="<?php echo $editMode ? htmlspecialchars($editData['nama']) : ''; ?>" 
                               required placeholder="Contoh: John Doe">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email: *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $editMode ? htmlspecialchars($editData['email']) : ''; ?>" 
                               required placeholder="Contoh: john@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="telepon">Telepon: *</label>
                        <input type="text" id="telepon" name="telepon" 
                               value="<?php echo $editMode ? htmlspecialchars($editData['telepon']) : ''; ?>" 
                               required placeholder="Contoh: 08123456789">
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <textarea id="alamat" name="alamat" 
                                  placeholder="Contoh: Jl. Raya No. 123, Jakarta"><?php echo $editMode ? htmlspecialchars($editData['alamat']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <?php echo $editMode ? '💾 Update Kontak' : '➕ Tambah Kontak'; ?>
                    </button>
                    <?php if ($editMode): ?>
                        <a href="index.php" class="btn btn-secondary">❌ Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="contacts-section">
                <h2>📋 Daftar Kontak</h2>
                <?php if (empty($_SESSION['contacts'])): ?>
                    <div class="empty-state">
                        <div style="font-size: 4em;">📭</div>
                        <h3>Belum Ada Kontak</h3>
                        <p>Mulai tambahkan kontak pertama Anda menggunakan form di atas</p>
                    </div>
                <?php else: ?>
                    <div class="contact-grid">
                        <?php foreach ($_SESSION['contacts'] as $contact): ?>
                            <div class="contact-card">
                                <h3><?php echo htmlspecialchars($contact['nama']); ?></h3>
                                <div class="contact-info">
                                    <strong>📧 Email:</strong> 
                                    <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>">
                                        <?php echo htmlspecialchars($contact['email']); ?>
                                    </a>
                                </div>
                                <div class="contact-info">
                                    <strong>📞 Telepon:</strong> 
                                    <a href="tel:<?php echo htmlspecialchars($contact['telepon']); ?>">
                                        <?php echo htmlspecialchars($contact['telepon']); ?>
                                    </a>
                                </div>
                                <?php if (!empty($contact['alamat'])): ?>
                                    <div class="contact-info">
                                        <strong>📍 Alamat:</strong><br>
                                        <span style="margin-left: 80px; display: block;">
                                            <?php echo nl2br(htmlspecialchars($contact['alamat'])); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                <div class="contact-date">
                                    ⏰ Ditambahkan: <?php echo $contact['created_at']; ?>
                                </div>
                                <div class="contact-actions">
                                    <a href="?edit=<?php echo $contact['id']; ?>" 
                                       class="btn btn-edit btn-small">✏️ Edit</a>
                                    <a href="?delete=<?php echo $contact['id']; ?>" 
                                       class="btn btn-delete btn-small"
                                       onclick="return confirm('Yakin ingin menghapus kontak <?php echo htmlspecialchars($contact['nama']); ?>?');">
                                        🗑️ Hapus
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>