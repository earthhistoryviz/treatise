<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fossil Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" type="text/css" href="style.css"/>
  <style>
    /* Styling the heading */
    .about-title {
        /* font-family: 'Georgia', serif; */
        font-size: 2.5rem;
        color: #2C3E50;
        text-align: center;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        border-bottom: 2px solid #3498DB;
        padding-bottom: 10px;
    }

    /* Styling the paragraph */
    .about-content {
        font-family: 'Arial', sans-serif;
        font-size: 1.2rem;
        line-height: 1.8;
        color: #34495E;
        text-align: justify;
        margin: 0 auto;
        max-width: 1800px; /* Increase max-width for wider content */
        background: #F4F6F7;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #3498DB;
    }

    /* Link styling */
    .about-content a {
        color: #3498DB;
        font-weight: bold;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .about-content a:hover {
        color: #2980B9;
    }

    /* Adding a subtle animation on hover */
    .about-content:hover {
        transform: scale(1.02);
        transition: transform 0.3s ease-in-out;
    }
</style>

</head>
<body>
    <div id="main-container">
        <?php include_once("navBar.php"); ?>
        <br><br>
        <h2 class="about-title">About</h2><br>
        <p class="about-content"> Dive into a world of in-depth analysis and scholarly insights. <br><br>
        The Treatise on Invertebrate Paleontology is a definitive multi-authored work of some 50 volumes, written by more than 300 paleontologists, and covering every phylum, class, order, family, and genus of fossil and extant (still living) invertebrate animals. The descriptions include their taxonomy, morphology, and stratigraphic and paleogeographic range. <br><br>
        The current editor is Bruce S. Lieberman at The Paleontological Institute at the University of Kansas in Lawrence, Kansas.  The online website system was developed in coordination with Dr. Lieberman's team by the Earth History Visualization team of undergraduate computer engineers at Purdue University under the guidance of James Ogg and Aaron Ault. The Treatise publication website is https://journals.ku.edu/InvertebratePaleo.
        </p>
        <br>
        <h2>API Documentation</h2>
        <p>Search the Treatise fossil dataset through the API. Each phylum is hosted on its own subsite and must be queried independently.</p>
        <div class="accordion" id="treatiseAPIAccordion" style="width: 80%; text-align: left;">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#treatiseAPIEndpoint" aria-expanded="true" aria-controls="treatiseAPIEndpoint">
                        Base URL and endpoint
                    </button>
                </h3>
                <div id="treatiseAPIEndpoint" class="accordion-collapse collapse show" data-bs-parent="#treatiseAPIAccordion">
                    <div class="accordion-body">
                        <p>Send a GET request to <code>https://&lt;phylum&gt;.treatise.geolex.org/searchAPI.php</code>, replacing <code>&lt;phylum&gt;</code> with a subsite name.</p>
                        <p>For example: <a href="https://brachiopod.treatise.geolex.org/searchAPI.php" target="_blank" rel="noopener noreferrer">Brachiopod API</a> or <a href="https://charophyte.treatise.geolex.org/searchAPI.php" target="_blank" rel="noopener noreferrer">Charophyte API</a>. Calling the endpoint without parameters returns the complete dataset for that subsite.</p>
                        <p>All query parameters are optional and can be combined.</p>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#treatiseAPIParameters" aria-expanded="false" aria-controls="treatiseAPIParameters">
                        Query parameters
                    </button>
                </h3>
                <div id="treatiseAPIParameters" class="accordion-collapse collapse" data-bs-parent="#treatiseAPIAccordion">
                    <div class="accordion-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr><th>Parameter</th><th>Type</th><th>Default</th><th>Description</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><code>searchquery</code></td><td>String</td><td>—</td><td>Search genus names; partial matches are supported (for example, <code>Horn</code> can match <code>Hornosaurus</code>).</td></tr>
                                    <tr><td><code>classfilter</code></td><td>String</td><td><code>All</code></td><td>Filter by taxonomic class.</td></tr>
                                    <tr><td><code>orderfilter</code></td><td>String</td><td><code>All</code></td><td>Filter by taxonomic order.</td></tr>
                                    <tr><td><code>subphylumfilter</code></td><td>String</td><td><code>All</code></td><td>Filter by subphylum.</td></tr>
                                    <tr><td><code>subclassfilter</code></td><td>String</td><td><code>All</code></td><td>Filter by subclass.</td></tr>
                                    <tr><td><code>geographyfilter</code></td><td>String</td><td><code>All</code></td><td>Filter by geographic region (for example, <code>USA</code>, <code>Russia</code>, or <code>North America</code>).</td></tr>
                                    <tr><td><code>stagefilter</code></td><td>String</td><td><code>All</code></td><td>Filter by geological stage (for example, <code>Holocene</code>). Use the full stage name; partial matching is not supported.</td></tr>
                                    <tr><td><code>agefilterstart</code></td><td>Number</td><td>—</td><td>Older (larger) age bound in Ma.</td></tr>
                                    <tr><td><code>agefilterend</code></td><td>Number</td><td>—</td><td>Younger (smaller) age bound in Ma.</td></tr>
                                    <tr><td><code>genusOnly</code></td><td>Boolean</td><td><code>false</code></td><td>When <code>true</code>, return only the <code>Genus</code> field.</td></tr>
                                    <tr><td><code>addSynonyms</code></td><td>Boolean</td><td><code>false</code></td><td>When <code>true</code>, include the <code>Synonyms</code> field in the response.</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p><strong>Age filtering:</strong> Results are limited to taxa whose full temporal range falls within the specified interval. <code>agefilterstart</code> must be the larger (older) value and <code>agefilterend</code> the smaller (younger) value.</p>
                        <p><strong>String filters:</strong> Passing <code>All</code> or leaving a filter empty matches all records, including records without a value for that field.</p>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#treatiseAPIExamples" aria-expanded="false" aria-controls="treatiseAPIExamples">
                        Example requests
                    </button>
                </h3>
                <div id="treatiseAPIExamples" class="accordion-collapse collapse" data-bs-parent="#treatiseAPIAccordion">
                    <div class="accordion-body">
                        <p>The examples use the <code>brachiopod</code> subsite:</p>
                        <ul>
                            <li><a href="https://brachiopod.treatise.geolex.org/searchAPI.php?searchquery=Sivorthis" target="_blank" rel="noopener noreferrer"><code>searchAPI.php?searchquery=Sivorthis</code></a> — find the genus <em>Sivorthis</em>.</li>
                            <li><a href="https://brachiopod.treatise.geolex.org/searchAPI.php?classfilter=Rhynchonellata&amp;geographyfilter=Europe" target="_blank" rel="noopener noreferrer"><code>searchAPI.php?classfilter=Rhynchonellata&amp;geographyfilter=Europe</code></a> — filter by class and geography.</li>
                            <li><a href="https://brachiopod.treatise.geolex.org/searchAPI.php?agefilterstart=100&amp;agefilterend=66" target="_blank" rel="noopener noreferrer"><code>searchAPI.php?agefilterstart=100&amp;agefilterend=66</code></a> — restrict results to the 100–66 Ma interval.</li>
                            <li><a href="https://brachiopod.treatise.geolex.org/searchAPI.php?searchquery=Lingula&amp;genusOnly=true&amp;addSynonyms=true" target="_blank" rel="noopener noreferrer"><code>searchAPI.php?searchquery=Lingula&amp;genusOnly=true&amp;addSynonyms=true</code></a> — return genus names with populated synonym information.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#treatiseAPIResponse" aria-expanded="false" aria-controls="treatiseAPIResponse">
                        Response format and synonym fallback
                    </button>
                </h3>
                <div id="treatiseAPIResponse" class="accordion-collapse collapse" data-bs-parent="#treatiseAPIAccordion">
                    <div class="accordion-body">
                        <p>The API returns JSON with data keyed by genus name. Each genus entry contains the available fields (or only the requested fields):</p>
                        <pre><code>{
  "data": {
    "GenusName": {
      "Phylum": "...",
      "Subphylum": "...",
      "Class": "...",
      "region": "...",
      "sub-region": "...",
      "province": "...",
      "sub_province": "..."
    }
  },
  "isSynonym": false
}</code></pre>
                        <p><code>data</code> is a dictionary of genus records. <code>isSynonym</code> indicates that the API retried the search against the synonym field after finding no genus-name match.</p>
                        <p>When a non-empty <code>searchquery</code> finds no genus-name match, the API retries the search against <code>Synonyms</code>. This fallback can help resolve legacy or alternative names.</p>
                        <p>By default, all available columns are returned. Use <code>genusOnly=true</code> to reduce the response when only genus names are needed; combine with <code>addSynonyms=true</code> to include synonyms.</p>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <?php
        $directoryPath = "./aboutPageFilesTreatise";
        $files = scandir($directoryPath, SCANDIR_SORT_DESCENDING);
        $mostRecentFile = null;
        $mostRecentDate = DateTime::createFromFormat('Y-m-d', '0000-00-00');
        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) != 'xlsx') {
                continue;
            }
            $fileNameParts = explode('_', $file, 2);
            $datePart = $fileNameParts[0];
            $fileDate = DateTime::createFromFormat('Y-m-d', $datePart);
            if ($fileDate > $mostRecentDate) {
                if ($mostRecentFile) unlink($mostRecentFile);
                $mostRecentDate = $fileDate;
                $mostRecentFile = $file;
            }
        } ?>
        <br>
        <br>
        <h2>Data Contributors</h2>
        <div id="people-container" class="container-fluid" style="width: 80%;">
            <?php
            include_once("SimpleXLSX.php");
            $directory = 'aboutPageFilesTreatise';
            $xlsx = SimpleXLSX::parse($directory . "/Treatise_Developers_Data.xlsx");
            if (!$xlsx) {
            } else {
                $rows = $xlsx->rows(0);
                $rows = array_slice($rows, 3); //Skip first 3 rows
                $peopleInfo = [];
                foreach ($rows as $row) {
                    $name = $row[0];
                    $role = $row[1];
                    $institution = $row[2];
                    $image_name = $row[3];
                    $imagePath = $directory . '/pictures/' . $image_name;
                    if (empty($image_name) || !file_exists($imagePath)) {
                        $image_name = 'Default.png';
                        $imagePath = $directory . '/pictures/' . $image_name;
                    }
                    $year = $row[4];
                    if (file_exists($imagePath)) {
                        $peopleInfo[] = [
                            'name' => $name,
                            'role' => $role,
                            'institution' => $institution,
                            'year' => $year,
                            'image' => $imagePath
                        ];
                    }
                }
                $htmlContent = '<div class="cards">';
                foreach ($peopleInfo as $people) {
                    $htmlContent .= '
                        <div class="card">
                            <img src="'.$people['image'].'" alt="'.$people['name'].'">
                            <br>
                            <div class="cards-body">
                                <h5 class="card-title">'. htmlspecialchars($people['name']) . '</h5>
                                <p class="card-subtitle">' . htmlspecialchars($people['institution']) . '</p>
                                <p class="card-text">'. htmlspecialchars($people['year']) . '</p>
                                <p class="card-text">'. htmlspecialchars($people['role']) . '</p>
                            </div>
                        </div>
                    ';
                }
                $htmlContent .= '</div>';         
                echo $htmlContent;
            } ?>
        </div>
        <br>
    </div>
    <style>
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            grid-auto-rows: auto;
            grid-gap: 1rem;
        }

        .card {
            border: 2px solid #e7e7e7;
            border-radius: 4px;
        }

        .card-img-top {
            max-width: 100%;
            height: auto;  
        }

        body {
            background: #eeeeee;
            text-align: center;
            font-family: 'Montserrat', sans-serif;
        }


        #footnotes-container {
            background-color: #222831;
            width: 100%;
            color: #eeeeee;
        }

        #main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            width: 100vp;
        }

        .container-fluid {
            padding: 0px;
        }

        h1 {
            color: #ff5722;
        }

        img[usemap] {
            width: 90%;
            height: 90%;
        }

        #searchbar {
            border-radius: 10px;
            border: 3px solid #ff5722;
        }

        #submitbtn {
            border-radius: 10px;
            background-color: #2d4059;
            color: #eeeeee;
            border: 3px solid #ff5722;
        }

        #submitbtn:hover {
            background-color: #1a2639;
        }

        .navbar {
            background-color: #222831 !important;
        }

        .form-control:disabled {
            cursor: not-allowed;
            opacity: 0.65;
            pointer-events: none;
            width: auto;
        }
    </style>





        <h2>Webpage Contributors</h2>
        <div id="people-container" class="container-fluid" style="width: 80%;">
            <?php
            include_once("SimpleXLSX.php");
            $directory = 'aboutPageFilesTreatise';
            $xlsx = SimpleXLSX::parse($directory . "/Treatise_Developers_Fall2025.xlsx");
            if (!$xlsx) {
            } else {
                $rows = $xlsx->rows(0);
                $rows = array_slice($rows, 3); //Skip first 3 rows
                $peopleInfo = [];
                foreach ($rows as $row) {
                    $name = $row[0];
                    $role = $row[1];
                    $institution = $row[2];
                    $image_name = $row[3];
                    $imagePath = $directory . '/pictures/' . $image_name;
                    if (empty($image_name) || !file_exists($imagePath)) {
                        $image_name = 'Default.png';
                        $imagePath = $directory . '/pictures/' . $image_name;
                    }
                    $year = $row[4];
                    if (file_exists($imagePath)) {
                        $peopleInfo[] = [
                            'name' => $name,
                            'role' => $role,
                            'institution' => $institution,
                            'year' => $year,
                            'image' => $imagePath
                        ];
                    }
                }
                $htmlContent = '<div class="cards">';
                foreach ($peopleInfo as $people) {
                    $htmlContent .= '
                        <div class="card">
                            <img src="'.$people['image'].'" alt="'.$people['name'].'">
                            <br>
                            <div class="cards-body">
                                <h5 class="card-title">'. htmlspecialchars($people['name']) . '</h5>
                                <p class="card-subtitle">' . htmlspecialchars($people['institution']) . '</p>
                                <p class="card-text">'. htmlspecialchars($people['year']) . '</p>
                                <p class="card-text">'. htmlspecialchars($people['role']) . '</p>
                            </div>
                        </div>
                    ';
                }
                $htmlContent .= '</div>';         
                echo $htmlContent;
            } ?>
        </div>
        <br>
    </div>
    <style>
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            grid-auto-rows: auto;
            grid-gap: 1rem;
        }

        .card {
            border: 2px solid #e7e7e7;
            border-radius: 4px;
        }

        .card-img-top {
            max-width: 100%;
            height: auto;  
        }

        body {
            background: #eeeeee;
            text-align: center;
            font-family: 'Montserrat', sans-serif;
        }


        #footnotes-container {
            background-color: #222831;
            width: 100%;
            color: #eeeeee;
        }

        #main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            width: 100vp;
        }

        .container-fluid {
            padding: 0px;
        }

        h1 {
            color: #ff5722;
        }

        img[usemap] {
            width: 90%;
            height: 90%;
        }

        #searchbar {
            border-radius: 10px;
            border: 3px solid #ff5722;
        }

        #submitbtn {
            border-radius: 10px;
            background-color: #2d4059;
            color: #eeeeee;
            border: 3px solid #ff5722;
        }

        #submitbtn:hover {
            background-color: #1a2639;
        }

        .navbar {
            background-color: #222831 !important;
        }

        .form-control:disabled {
            cursor: not-allowed;
            opacity: 0.65;
            pointer-events: none;
            width: auto;
        }
    </style>





    
    <p><br><br>
        All content is provided open access with a Creative Commons Attribution 4.0 (CC BY) license.
    </p>
</body>
</html>