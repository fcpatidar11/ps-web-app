@if(!empty($current_category_rank))
<span class="value1"><?= $current_category_rank; ?>
	
<?php if ($current_category_rank_status > 0) { ?>
 <sup class="sub"><span style="color:#3FFF33 ;">  <?= $current_category_rank_status;?></span></sup>
 <?php }elseif ($current_category_rank_status < 0){ ?>
 <sup class="sub"><span style="color:#ff6027 ;"><?= $current_category_rank_status;?> </span></sup>
 <?php }else{ ?>
 <sup class="sub"><span>-- </span></sup>
 <?php } ?>
 @endif
</span>