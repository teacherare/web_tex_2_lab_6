<?php
include_once("db.php");
// nechinchi betdagi ma'lumotni chop etish
$bet = isset($_GET['bet']) ? (int)$_GET['bet'] : 1;
if ($bet < 1) {
  $bet = 1;
}

$a = isset($_GET['a']) ? $_GET['a'] : "";
$b = isset($_GET['b']) ? $_GET['b'] : "";

// bir betdagi satrlar soni
$bbss = 5;
// betdagi boshlanadigan satr raqami
$bbsr = ($bet - 1) * $bbss;
// Ma'lumotlar bazasidagi jami satrlar soni
$jamiSurov = "SELECT COUNT(*) AS jami FROM buyurtmalar WHERE buyurtmachi LIKE '%$b%'";
$sanashNatijasi = $link->query($jamiSurov);
$jamiSatrlar = $sanashNatijasi->fetch_assoc()['jami'];
//Jami betlar sonini aniqlash
$jamiBetlar = ceil($jamiSatrlar / $bbss);
// tartiblash so'rovi uchun
if ($a == 'DESC') {
  $tartib = 'ORDER BY id_tort DESC';
} elseif ($a == 'ASC') {
  $tartib = 'ORDER BY id_tort ASC';
} else {
  $tartib = '';
}
// tanlangan betga tegishli ma’lumotlarni olish
$surov = "SELECT * FROM buyurtmalar WHERE buyurtmachi LIKE '%$b%' $tartib LIMIT $bbss OFFSET $bbsr";
$natija = $link->query($surov);
?>
<div class="container-fluid">
  <br> <!-- Ma'lumotlarni jadvalda chop etish -->
  <table class="table table-bordered table-striped table-sm">
    <thead class="table-dark text-center">
      <tr>
        <th>Tort id raqami</th>
        <th>Soni</th>
        <th>Buyurtmachi</th>
        <th>Yetkazish manzili</th>
        <th>Tel</th>
        <th>Email</th>
        <th>Holat</th>
        <th>Amal</th>
      </tr>
    </thead>
    <tbody class="align-middle">
      <?php while ($satr = $natija->fetch_assoc()): ?>
        <tr>
          <td><?= $satr['id_tort'] ?></td>
          <td><?= $satr['soni'] ?></td>
          <td><?= $satr['buyurtmachi'] ?></td>
          <td><?= $satr['manzil'] ?></td>
          <td><?= $satr['tel'] ?></td>
          <td><?= $satr['email'] ?></td>
          <td class="text-center ">
            <?php
            if ($satr['holat'] == 0) {
              $rang = 'warning';
              $matn = 'Yangi buyurtma';
            } elseif ($satr['holat'] == 1) {
              $rang = 'danger';
              $matn = 'Rad etildi';
            } elseif ($satr['holat'] == 2) {
              $rang = 'info';
              $matn = 'Qabul qilindi';
            } elseif ($satr['holat'] == 3) {
              $rang = 'primary';
              $matn = 'Yetkazilmoqda';
            } else {
              $rang = 'success';
              $matn = 'Tugallandi';
            }
            ?>
            <div class="p-1 text-bg-<?= $rang; ?>" id = "holat-<?= $satr['id'] ?>">
              <?= $matn; ?>
            </div>
          </td>
          <td>
            <select class="form-select holat-tanla" data-id = "<?= $satr['id'] ?>">
              <option disabled selected>Amal tanlang</option>
              <option value="1" <?php if ($satr['holat'] != 0) echo "disabled"; ?>>
                Rad etish
              </option>
              <option value="2" <?php if ($satr['holat'] != 0) echo "disabled"; ?>>
                Qabul qilish
              </option>
              <option value="3" <?php if ($satr['holat'] != 2) echo "disabled"; ?>>
                Yetkazish
              </option>
              <option value="4" <?php if ($satr['holat'] != 3) echo "disabled"; ?>>
                Tugatish
              </option>
            </select>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>



  <!-- Sahifalarni boshqarish tugmalari -->
  <ul class="pagination">
    <li class="page-item <?php if ($bet == 1) echo "disabled";  ?>">
      <a class="page-link" href="<?= $bet - 1 ?>">Oldingi</a>
    </li>
    <?php for ($i = 1; $i <= $jamiBetlar; $i++): ?>
      <li class="page-item <?= $i == $bet ? 'active' : '' ?>">
        <a class="page-link" href="<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
    <li class="page-item <?php if ($bet == $jamiBetlar) echo "disabled";  ?>">
      <a class="page-link" href="<?= $bet + 1 ?>">Keyingi</a>
    </li>
  </ul>
</div>