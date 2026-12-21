<?php
    include 'include/header.php';
    require_once 'include/functions.php';

    // Log page visit
    log_page_visit($conn, 'lgas');
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Local Government Areas</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li class="current">Local Government Areas</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- LGAs Section -->
    <section id="lgas" class="lgas section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-center">
                    <h2>The 44 Local Government Areas of Kano State</h2>
                    <p>Kano State is divided into forty-four (44) Local Government Areas (LGAs), each administered by a Local Government Council. Below is a complete list of the LGAs.</p>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="row">
                    <?php
                        $lgas = [
                            'Ajingi', 'Albasu', 'Bagwai', 'Bebeji', 'Bichi', 'Bunkure', 'Dala', 'Dambatta', 'Dawakin Kudu', 'Dawakin Tofa',
                            'Doguwa', 'Fagge', 'Gabasawa', 'Garko', 'Garun Mallam', 'Gaya', 'Gezawa', 'Ghari', 'Gwale', 'Gwarzo', 'Kabo',
                            'Kano Municipal', 'Karaye', 'Kibiya', 'Kiru', 'Kumbotso', 'Kura', 'Madobi', 'Makoda', 'Minjibir',
                            'Nassarawa', 'Rano', 'Rimin Gado', 'Rogo', 'Shanono', 'Sumaila', 'Takai', 'Tarauni', 'Tofa', 'Tsanyawa',
                            'Tudun Wada', 'Ungogo', 'Warawa', 'Wudil'
                        ];
                        sort($lgas);
                        $columns = 3;
                        $lgas_per_column = ceil(count($lgas) / $columns);
                        $lga_chunks = array_chunk($lgas, $lgas_per_column);
                    ?>

                    <?php foreach ($lga_chunks as $chunk): ?>
                    <div class="col-md-4">
                        <ul class="list-unstyled lga-list">
                            <?php foreach ($chunk as $lga): ?>
                                <li><i class="bi bi-geo-alt-fill text-success"></i> <?= htmlspecialchars($lga) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="lga-sidebar p-3 rounded" style="background-color: #f8f9fa;">
                    <img src="assets/img/kano-map.webp" class="img-fluid rounded shadow-sm mb-3" alt="Map of Kano State LGAs">
                    <h4>Administrative Structure</h4>
                    <p>Kano State is one of the 36 states of Nigeria, located in the northern part of the country. The state is further divided into these 44 LGAs to bring governance closer to the people and facilitate grassroots development.</p>
                    <p>Each LGA is headed by a Chairman, who is the chief executive, and a council of elected councilors representing various wards.</p>
                </div>
            </div>
        </div>
      </div>
    </section><!-- End LGAs Section -->

    <style>
        .lga-list li {
            padding: 5px 0;
        }
    </style>

</main>

<?php
    include 'include/footer.php';
?>
