<?php
require_once 'functions.php';

/** LOGIN **/
if ($act == 'login') {
    $username = esc_field($_POST['username']);
    $password = esc_field($_POST['password']);

    $row = $db->get_row("SELECT * FROM user WHERE username='$username' AND password='$password'");
    if ($row) {
        $_SESSION['login'] = $row->username;
        $_SESSION['level'] = strtolower($row->level);
        redirect_js("index.php");
    } else {
        print_msg("Salah kombinasi username dan password.");
    }
} else if ($mod == 'password') {
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];
    $password3 = $_POST['password3'];

    $row = $db->get_row("SELECT * FROM user WHERE username='$_SESSION[login]' AND password='$password1'");

    if ($password1 == '' || $password2 == '' || $password3 == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif (!$row)
        print_msg('Password lama salah.');
    elseif ($password2 != $password3)
        print_msg('Password baru dan konfirmasi password baru tidak sama.');
    else {
        $db->query("UPDATE user SET password='$password2' WHERE username='$_SESSION[login]'");
        print_msg('Password berhasil diubah.', 'success');
    }
} elseif ($act == 'logout') {
    unset($_SESSION['login']);
    header("location:login.php");
}

/** user */
elseif ($mod == 'user_tambah') {
    $kode_user = $_POST['kode_user'];
    $nama_user = $_POST['nama_user'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    if ($kode_user == '' || $username == '' || $password == '' || $nama_user == '' || $level == '')
        print_msg("Field yang bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT * FROM user WHERE kode_user='$kode_user' AND kode_user<>'$_GET[ID]'")) {
        print_msg("Kode sudah ada!");
    } elseif ($db->get_row("SELECT * FROM user WHERE username='$username' AND kode_user<>'$_GET[ID]'")) {
        print_msg("User sudah ada!");
    } else {
        $db->query("INSERT INTO user (kode_user, username, password, nama_user, level) 
                                    VALUES ('$kode_user', '$username', '$password', '$nama_user', '$level')");
        redirect_js("index.php?m=user");
    }
} else if ($mod == 'user_ubah') {
    $kode_user = $_POST['kode_user'];
    $nama_user = $_POST['nama_user'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    if ($kode_user == '' || $username == '' || $password == '' || $nama_user == '' || $level == '')
        print_msg("Field yang bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT * FROM user WHERE username='$username' AND kode_user<>'$_GET[ID]'")) {
        print_msg("User sudah ada!");
    } else {
        $db->query("UPDATE user SET 
                username='$username', 
                password='$password', 
                nama_user='$nama_user',                                         
                level='$level'
            WHERE kode_user='$_GET[ID]'");
        redirect_js("index.php?m=user");
    }
} else if ($act == 'user_hapus') {
    $db->query("DELETE FROM user WHERE kode_user='$_GET[ID]'");
    header("location:index.php?m=user");
}
/** alternatif **/
elseif ($mod == 'alternatif_tambah') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $keterangan = $_POST['keterangan'];

    if ($kode == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM alternatif WHERE kode_alternatif='$kode'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("INSERT INTO alternatif (kode_alternatif, nama_alternatif, keterangan) VALUES ('$kode', '$nama', '$keterangan')");
        $db->query("INSERT INTO rel_alternatif(kode_alternatif, kode_kriteria, kode_subkriteria) 
            SELECT '$kode', kode_kriteria, 0 FROM kriteria");
        redirect_js("index.php?m=alternatif");
    }
} elseif ($mod == 'alternatif_ubah') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $gambar = $_FILES['gambar'];
    $keterangan = $_POST['keterangan'];

    if ($kode == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM alternatif WHERE kode_alternatif='$kode' AND kode_alternatif<>'$_GET[ID]'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("UPDATE alternatif SET kode_alternatif='$kode', nama_alternatif='$nama', keterangan='$keterangan' WHERE kode_alternatif='$_GET[ID]'");
        redirect_js("index.php?m=alternatif");
    }
} elseif ($act == 'alternatif_hapus') {
    $db->query("DELETE FROM alternatif WHERE kode_alternatif='$_GET[ID]'");
    $db->query("DELETE FROM rel_alternatif WHERE kode_alternatif='$_GET[ID]'");
    header("location:index.php?m=alternatif");
}
/** kriteria */
elseif ($mod == 'kriteria_tambah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $nama_kriteria = $_POST['nama_kriteria'];
    if ($kode_kriteria == '' || $nama_kriteria == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM kriteria WHERE kode_kriteria='$kode_kriteria'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("INSERT INTO kriteria (kode_kriteria, nama_kriteria) VALUES ('$kode_kriteria', '$nama_kriteria')");
        $db->query("INSERT INTO rel_kriteria(ID1, ID2, nilai) SELECT '$kode_kriteria', kode_kriteria, 1 FROM kriteria");
        $db->query("INSERT INTO rel_kriteria(ID1, ID2, nilai) SELECT kode_kriteria, '$kode_kriteria', 1 FROM kriteria WHERE kode_kriteria<>'$kode_kriteria'");

        $db->query("INSERT INTO rel_alternatif(kode_alternatif, kode_kriteria, kode_subkriteria) 
            SELECT kode_alternatif, '$kode_kriteria', 0 FROM alternatif");

        redirect_js("index.php?m=kriteria");
    }
} else if ($mod == 'kriteria_ubah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $nama_kriteria = $_POST['nama_kriteria'];
    if ($kode_kriteria == '' || $nama_kriteria == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM kriteria WHERE kode_kriteria='$kode_kriteria' AND kode_kriteria<>'$_GET[ID]'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("UPDATE kriteria SET kode_kriteria='$kode_kriteria', nama_kriteria='$nama_kriteria' WHERE kode_kriteria='$_GET[ID]'");
        redirect_js("index.php?m=kriteria");
    }
} else if ($act == 'kriteria_hapus') {
    $db->query("DELETE FROM kriteria WHERE kode_kriteria='$_GET[ID]'");
    $db->query("DELETE FROM rel_kriteria WHERE ID1='$_GET[ID]' OR ID2='$_GET[ID]'");
    $db->query("DELETE FROM rel_subkriteria
        WHERE ID1 IN(SELECT kode_subkriteria FROM subkriteria WHERE kode_kriteria='$_GET[ID]')
        OR ID2 IN(SELECT kode_subkriteria FROM subkriteria WHERE kode_kriteria='$_GET[ID]')");
    $db->query("DELETE FROM rel_alternatif
        WHERE kode_subkriteria IN(SELECT kode_subkriteria FROM subkriteria WHERE kode_kriteria='$_GET[ID]')");
    $db->query("DELETE FROM subkriteria WHERE kode_kriteria='$_GET[ID]'");
    $db->query("DELETE FROM rel_alternatif WHERE kode_kriteria='$_GET[ID]'");
    header("location:index.php?m=kriteria");
}

/** rel_alternatif */
else if ($act == 'rel_alternatif_ubah') {
    foreach ((array) $_POST['nilai'] as $key => $val) {
        $db->query("UPDATE rel_alternatif SET kode_subkriteria='$val' WHERE ID='$key'");
    }
    header("location:index.php?m=rel_alternatif");
}

/** rel_kriteria */
else if ($mod == 'rel_kriteria') {
    $ID1 = $_POST['ID1'];
    $ID2 = $_POST['ID2'];
    $nilai = abs($_POST['nilai']);

    if ($ID1 == $ID2 && $nilai <> 1)
        print_msg("Kriteria yang sama harus bernilai 1.");
    else {
        $db->query("UPDATE rel_kriteria SET nilai=$nilai WHERE ID1='$ID1' AND ID2='$ID2'");
        $db->query("UPDATE rel_kriteria SET nilai=1/$nilai WHERE ID2='$ID1' AND ID1='$ID2'");
        print_msg("Nilai kriteria berhasil diubah.", 'success');
    }
}

/** subkriteria */
elseif ($mod == 'subkriteria_tambah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $kode_subkriteria = $_POST['kode_subkriteria'];
    $nama_subkriteria = $_POST['nama_subkriteria'];
    if ($kode_kriteria == '' || $kode_subkriteria == '' || $nama_subkriteria == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM subkriteria WHERE kode_subkriteria='$kode_subkriteria'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("INSERT INTO subkriteria (kode_subkriteria, kode_kriteria, nama_subkriteria) VALUES ('$kode_subkriteria', '$kode_kriteria', '$nama_subkriteria')");
        $db->query("INSERT INTO rel_subkriteria(ID1, ID2, nilai) SELECT '$kode', kode_subkriteria, 1 FROM subkriteria");
        $db->query("INSERT INTO rel_subkriteria(ID1, ID2, nilai) SELECT kode_subkriteria, '$kode_subkriteria', 1 FROM subkriteria WHERE kode_subkriteria<>'$kode_subkriteria'");

        redirect_js("index.php?m=subkriteria");
    }
} else if ($mod == 'subkriteria_ubah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $kode_subkriteria = $_POST['kode_subkriteria'];
    $nama_subkriteria = $_POST['nama_subkriteria'];
    if ($kode_kriteria == '' || $kode_subkriteria == '' || $nama_subkriteria == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM subkriteria WHERE kode_subkriteria='$kode_subkriteria' AND kode_subkriteria<>'$_GET[ID]'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("UPDATE subkriteria SET kode_subkriteria='$kode_subkriteria', kode_kriteria='$kode_kriteria', nama_subkriteria='$nama_subkriteria' WHERE kode_subkriteria='$_GET[ID]'");
        redirect_js("index.php?m=subkriteria");
    }
} else if ($act == 'subkriteria_hapus') {
    $db->query("DELETE FROM subkriteria WHERE kode_subkriteria='$_GET[ID]'");
    $db->query("DELETE FROM rel_subkriteria WHERE ID1='$_GET[ID]' OR ID2='$_GET[ID]'");
    header("location:index.php?m=subkriteria");
}

/** rel_subkriteria */
else if ($mod == 'rel_subkriteria') {
    $ID1 = $_POST['ID1'];
    $ID2 = $_POST['ID2'];
    $nilai = abs($_POST['nilai']);

    if ($ID1 == $ID2 && $nilai <> 1) {
        print_msg("Kriteria yang sama harus bernilai 1.");
    } else {
        // Cek apakah data sudah ada
        $cek = $db->get_var("SELECT COUNT(*) FROM rel_subkriteria WHERE ID1='$ID1' AND ID2='$ID2'");

        if ($cek > 0) {
            // Jika data ada, lakukan update
            $db->query("UPDATE rel_subkriteria SET nilai=$nilai WHERE ID1='$ID1' AND ID2='$ID2'");
            $db->query("UPDATE rel_subkriteria SET nilai=1/$nilai WHERE ID1='$ID2' AND ID2='$ID1'");
        } else {
            // Jika data belum ada, lakukan insert
            $db->query("INSERT INTO rel_subkriteria (ID1, ID2, nilai) VALUES ('$ID1', '$ID2', $nilai)");
            $db->query("INSERT INTO rel_subkriteria (ID1, ID2, nilai) VALUES ('$ID2', '$ID1', " . (1/$nilai) . ")");
        }

        print_msg("Nilai subkriteria berhasil diubah.", 'success');
    }
}

