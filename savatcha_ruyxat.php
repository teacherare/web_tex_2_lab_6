<?php
session_start();
include "db.php";
$u_ruyxat = $link->query("SELECT * FROM savatcha WHERE user_id = {$_SESSION['user_id']}");
if ($u_ruyxat->num_rows == 0) {
  echo "null";
  exit;
}

while ($ruyxat = $u_ruyxat->fetch_assoc()):
?>
  <div class="row savatcha-item" data-tort-id="<?= $ruyxat['tort_id'] ?>">
    <div class="col-3">
      <input type="hidden" name="id[]" value="<?= $ruyxat['tort_id'] ?>">
      Tort id raqami: <?= $ruyxat['tort_id'] ?>
    </div>
    <div class="col-3">
      Tort soni:
    </div>
    <div class="col-2">
      <input type="number" name="soni[]" min="1" value="<?= $ruyxat['soni'] ?>" class="form-control">
    </div>
    <div class="col-4">
      <button
        class="btn btn-danger delete"
        type="button"
        data-tort-id="<?= $ruyxat['tort_id'] ?>">
        O'chirish
      </button>
    </div>
  </div>
  <hr>
<?php endwhile; ?>
<div id="sBtn" class="text-center">
  <button type="submit" class="btn btn-primary" >Buyurtma berish</button>
  <br>
  <br>
  <h6 class="text-info">Savatchaga qo'shilgan tortlar sonini o'zgartirishingiz mumkin!</h6>
</div>