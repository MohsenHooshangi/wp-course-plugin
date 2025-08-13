<div class="rating-overview border">
    <div class="rating-overview-box">
        <span class="rating-overview-box-total"><?php echo rtrim(ceil($Comment->comment_rate_avg($slug))) ?></span>
        <span class="rating-overview-box-percent">از امتیاز 5</span>
        <div class="listing-rating <?php echo rtrim(ceil($Comment->comment_rate_avg($slug))) > 3 ? 'high' : 'mid' ?>">
            <?php echo $Comment->rating_star(rtrim(ceil($Comment->comment_rate_avg($slug)))) ?>
        </div>
    </div>
    
    <div class="rating-bars">
        <div class="rating-bars-item">
            <span class="rating-bars-name">5 ستاره</span>
            <span class="rating-bars-inner">
											<span class="rating-bars-rating high">
												<span class="rating-bars-rating-inner"
                                                      style="width: <?php echo $Comment->comment_rate_by_percent($slug, '5') ?>%;"></span>
											</span>
											<strong><?php echo $Comment->comment_rate_by_percent($slug, '5') ?>%</strong>
										</span>
        </div>
        <div class="rating-bars-item">
            <span class="rating-bars-name">4 ستاره</span>
            <span class="rating-bars-inner">
											<span class="rating-bars-rating good">
												<span class="rating-bars-rating-inner"
                                                      style="width: <?php echo $Comment->comment_rate_by_percent($slug, '4') ?>%;"></span>
											</span>
											<strong><?php echo $Comment->comment_rate_by_percent($slug, '4') ?>%</strong>
										</span>
        </div>
        <div class="rating-bars-item">
            <span class="rating-bars-name">3 ستاره</span>
            <span class="rating-bars-inner">
											<span class="rating-bars-rating mid">
												<span class="rating-bars-rating-inner"
                                                      style="width: <?php echo $Comment->comment_rate_by_percent($slug, '3') ?>%;"></span>
											</span>
											<strong><?php echo $Comment->comment_rate_by_percent($slug, '3') ?>%</strong>
										</span>
        </div>
        <div class="rating-bars-item">
            <span class="rating-bars-name">2 ستاره</span>
            <span class="rating-bars-inner">
											<span class="rating-bars-rating poor">
												<span class="rating-bars-rating-inner"
                                                      style="width:<?php echo $Comment->comment_rate_by_percent($slug, '2') ?>%;"></span>
											</span>
											<strong><?php echo $Comment->comment_rate_by_percent($slug, '2') ?>%</strong>
										</span>
        </div>
        <div class="rating-bars-item">
            <span class="rating-bars-name">1 ستاره</span>
            <span class="rating-bars-inner">
											<span class="rating-bars-rating poor">
												<span class="rating-bars-rating-inner"
                                                      style="width:<?php echo $Comment->comment_rate_by_percent($slug, '1') ?>%;"></span>
											</span>
											<strong><?php echo $Comment->comment_rate_by_percent($slug, '1') ?>%</strong>
										</span>
        </div>
    </div>
</div>
