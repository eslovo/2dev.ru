<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

?>
<section id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="section-heading">Контакты</h2>
                <h3 class="section-subheading text-muted">(В рабочие часы всегда лучше позвонить)</h3>
            </div>

        <?php
        foreach ($address as $key => $city) {
            foreach ($city as $ind => $value) {
                ?>
                    <div class="row">
                        <address class="col-lg-4">
                            <h2><a href="tel:<?php echo $value['phoneLink']; ?>"><span class="phone"><?php echo $value['phone']; ?></span></a></h2>
                            <div class="clearfix">&nbsp;</div>
                            <?php echo $value['bz-center']; ?><br/>
                            <?php echo $value['street']; ?><br/>
                            <?php echo $value['city']; ?>, <?php echo $value['index']; ?>
                            <div class="clearfix">&nbsp;</div>
                            <a href="<?php echo $value['emailLinkCoded']; ?>"><?php echo $value['emailCoded']; ?></a>
                            <div class="clearfix">&nbsp;</div>
                        </address>
                        <div class="col-lg-8">
                            <p>
                                <script type="text/javascript" charset="utf-8" async src="<?php echo $value['yaMap']; ?>"></script>
                            </p>
                        </div>
                    </div>

                    <div class="clearfix">&nbsp;</div>
                <?php
            }
        }
        ?>
    
    </div>
</section>