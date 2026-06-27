<td>
    <a href="edit_transaksi.php?id=<?php echo $d['id_transaksi']; ?>" class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="hapus_transaksi.php?id=<?php echo $d['id_transaksi']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus data?')">
        Hapus
    </a>
</td>