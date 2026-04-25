<?php
include 'inc/header.php';
$city = $_GET['city'] ?? 'sharm';
$cities = [

    "sharm" => [
        "title" => "Sharm El Sheikh",
        "image" => "images/sharm.jpg",
        "desc"  => "Sharm El Sheikh is a beautiful resort town famous for diving and coral reefs."
    ],

    "hurghada" => [
        "title" => "Hurghada",
        "image" => "images/hurghada.jpg",
        "desc"  => "Hurghada is known for its beaches and vibrant marine life."
    ],

    "aswan" => [
        "title" => "Aswan",
        "image" => "images/aswan.jpg",
        "desc"  => "Aswan is famous for the Nile River and historic temples."
    ],

    "portsaid" => [
        "title" => "Port Said",
        "image" => "images/portsaid.jpg",
        "desc"  => "Port Said is a coastal city located at the entrance of the Suez Canal."
    ]
];
$data = $cities[$city] ?? $cities['sharm'];
?>
<main class="container my-4">
    <section class="p-5 bg-light rounded shadow">
        <div class="row align-items-center">

            <div class="col-md-6">
                <img src="<?php echo $data['image']; ?>"
                     class="img-fluid rounded"
                     alt="<?php echo $data['title']; ?>">
            </div>
            <div class="col-md-6">
                <h2 class="display-5 fw-bold">
                    <?php echo $data['title']; ?>
                </h2>
                <p class="lead">
                    <?php echo $data['desc']; ?>
                </p>
                <a href="index.php"class="btn btn-warning btn-lg mt-3">Back to Home</a>
            </div>
        </div>
    </section>
</main>
<?php include 'inc/footer.php'; ?>