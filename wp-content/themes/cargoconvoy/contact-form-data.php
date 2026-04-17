<?php
/**
 * Template Name: Contact Data
 */
include('component/header.php');
?>
<style>
  table#contactFormData {
    width: 100%;
}
section.contact-form-data {
    padding: 50px 0;
}
thead {
    background: #a6ce3a;
}thead tr th {
  padding: 10px 6px;
}
td {
    padding: 10px 10px;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="breadcrumb-area bg-overlay-2" style="background: url('<?php echo get_template_directory_uri(); ?>/img/banner/breadcrumb.png');">
    <div class="container">
        <div class="row">
            <div class="col-6">
                <div class="breadcrumb-inner">
                    <div class="section-title mb-0">
                        <h2 class="page-title">Contact Form Data
                        </h2>
                        <ul class="page-list"><li><a href="<?php echo site_url('/'); ?>">HOME</a></li> /
                            <li class="ps-0">Contact Form Data
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="contact-form-data">
  <div class="container-fluid">
    <div class="text-center">
       <h2><b>Contact Form Data</b></h2>
    </div>
      <div class="table-responsive">
        <?php echo do_shortcode('[contact_form_data]'); ?>
      </div>
  </div>
</section>
<?php
include('component/footer.php');
?>
