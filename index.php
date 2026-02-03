<?php
$title = "Personal Blog";
$logo = "img/logo.png";
$me = "img/HV 2.png";

$firstName_author = "Harold";
$middleName_author = "Ortiguero";
$lastName_author = "Valdez";

$fullName1_author = "$firstName_author $lastName_author";
$fullName2_author = $firstName_author . " " . $middleName_author . " " . $lastName_author;

$mailIcon = "img/mailIcon.png";
$email = "valdez.harold.ortiguero0123@gmail.com";


$phoneIcon = "img/phoneIcon.png";
$phone = "+63 995-5524-5**";

$article = "Article";
$overview = "Overview";
$background = "Background";
$education = "Education";
$interests = "Interests";
$socials = "Socials";


$futureMe = "ASPIRING FRONTEND DEVELOPER";
$program = "Bachelor of Science in Information Technology";
$nicknames = "Kakong, Kakz";
$institution = "Nueva Ecija University of Science and Technology (NEUST) – Sumacab Campus";
$yearLevel = "3rd Year";
$interests2 = "Programming, Designing, Web Development";
$skills = "Basic PHP, HTML, CSS";
$status = "Student";
$academicFocus = "Web Systems Development";
$website = "http://PersonalWebsite/haroldvaldez/IT";
$signature = "img/signature.png";

$facebookIcon = "img/facebook.png";
$githubIcon = "img/github.png";
$instagramIcon = "img/instagramicon.png";

$overviewText1 = "This personal blog provides an overview of Harold Valdez’s background, education, 
interests, and learning experiences in information technology. The website is structured similarly to a 
Wikipedia article to emphasize clarity, organization, and readability.";

$overviewText2 = "It was created as part of an academic requirement to demonstrate the application of 
PHP concepts. The content focuses on presenting factual and concise information in a professional manner.";

$backgroundText = "At the beginning of his academic journey, Harold Valdez had limited experience in designing, 
programming, and web development. Adjusting to these areas presented initial challenges during his early exposure 
to information technology concepts. Over time, his personal interest in the field influenced his willingness to 
learn and improve. This gradual development shaped his approach to learning web-related topics.";

$educationText = "$fullName2_author is currently a third-year Bachelor of Science in Information Technology 
student at Nueva Ecija University of Science and Technology (NEUST) – Sumacab Campus. His academic program includes 
subjects related to programming, web systems, and software development. Through his coursework, he is gradually building 
foundational skills in these areas. His education supports his ongoing effort to learn and improve in the field of information technology.";

$interestsText = "His interests include programming, web development, and other areas related to information technology. 
He is open to learning new concepts and improving existing skills as part of his academic growth. He values opportunities 
that allow practice and skill development. These interests reflect his intention to continue learning and gaining experience in the field.";

$year = "2026";
$copyright = "© " . $year . " " . $fullName1_author;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>
    <div class="container">

        <div class="header">
            <a href=""><img src="<?= $logo ?>" alt="Logo"></a>

            <div class="header2">
                <div>
                    <h1><?= $fullName1_author ?></h1>
                    <h3><?= $title ?></h3>
                </div>

                <ul>
                    <li>
                        <a class="email-info" href="">
                            <img class="mail-icon" src="<?= $mailIcon ?>" alt="Email">
                            <span><?= $email ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <img class="phone-icon" src="<?= $phoneIcon ?>" alt="Phone">
                            <span><?= $phone ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="container2">

            <h2 class="ako"><?= $fullName2_author ?></h2>

            <div class="main-nav" id="main-nav">
                <div>
                    <a href="#article" id="nav-article"><span><?= $article ?></span></a>
                </div>

                <ul class="nav" id="nav-list">
                    <li><a href="#overview" id="nav-overview"><span><?= $overview ?></span></a></li>
                    <li><a href="#background" id="nav-background"><span><?= $background ?></span></a></li>
                    <li><a href="#education" id="nav-education"><span><?= $education ?></span></a></li>
                    <li><a href="#interests" id="nav-interests"><span><?= $interests ?></span></a></li>
                    <li><a href="#socials" id="nav-socials"><span><?= $socials ?></span></a></li>
                </ul>
            </div>

            <div class="container3">

                <div class="left-side">
                    <h2 class="overbyu" id="overview"><?= $overview ?></h2>
                    <p><?= $overviewText1 ?></p>
                    <div class="margin-p">
                        <p><?= $overviewText2 ?></p>
                    </div>

                    <div class="background-section" id="background">
                        <h2><?= $background ?></h2>
                    </div>
                    <p class="background-p"><?= $backgroundText ?></p>

                    <div class="education-section" id="education">
                        <h2><?= $education ?></h2>
                    </div>
                    <p class="education-p"><?= $educationText ?></p>

                    <div class="interests-section" id="interests">
                        <h2><?= $interests ?></h2>
                    </div>
                    <p class="interests-p"><?= $interestsText ?></p>
                </div>

                <div class="right-side">
                    <div class="container4">
                        <div class="info-box-header">
                            <h2 class="nameKo"><?= $fullName2_author ?></h2>
                            <h3 class="futureMe"><?= $futureMe ?></h3>
                            <img class="me" src="<?= $me ?>" alt="Me">
                        </div>

                        <div class="info-box-body">
                            <h4>Full name</h4><span><?= $fullName2_author ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Nicknames</h4><span><?= $nicknames ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Education</h4><span><?= $program ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Institution</h4><span><?= $institution ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Year Level</h4><span><?= $yearLevel ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Interests</h4><span><?= $interests2 ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Skills</h4><span><?= $skills ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Status</h4><span><?= $status ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Acad. Focus</h4><span><?= $academicFocus ?></span>
                        </div>
                        <div class="info-box-body">
                            <h4>Website</h4><a href="http://127.0.0.1:5502/Personal%20Website/index.html" target="_blank"><?= $website ?></a>
                        </div>

                        <div class="info-box-body-signature">
                            <h3 class="signature">Signature</h3>
                            <img src="<?= $signature ?>" alt="Signature">
                        </div>
                    </div>
                </div>

            </div>

            <div class="socials-section" id="socials">
                <h2><?= $socials ?></h2>
            </div>

            <div class="container5">
                <div class="left-side-footer">
                    <div class="social-icons">
                        <a href="#"><img class="facebookIcon" src="<?= $facebookIcon ?>"><span class="social-font">Facebook | Harold Valdez</span></a>
                    </div>
                    <div class="social-icons">
                        <a href="#"><img class="gitHubIcon" src="<?= $githubIcon ?>"><span class="social-font">GitHub | Kakong Valdez</span></a>
                    </div>
                    <div class="social-iconss">
                        <a href="#"><img class="instagramIcon" src="<?= $instagramIcon ?>"><span class="social-font">Instagram | Harold Valdez</span></a>
                    </div>
                </div>

                <div class="right-side-footer">
                    <p class="right-font"><?= $copyright ?></p>
                    <p class="right-font"><?= "$title | PHP Web Systems" ?></p>
                </div>
            </div>

        </div>
    </div>
</body>

</html>