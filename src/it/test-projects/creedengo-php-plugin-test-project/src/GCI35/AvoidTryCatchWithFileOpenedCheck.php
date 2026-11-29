<?php

try {
    $file = 'file';
    PDF_open_image_file( // NOK {{Avoid the use of try-catch with a file open in try block}}
        pdf_new(),
        'jpeg',
        $file,
        '',
        0
    );
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    try {
        $hello = 'Hello';
    } catch (Exception $e) {
        PDF_open_image_file( // NOK {{Avoid the use of try-catch with a file open in try block}}
            pdf_new(),
            'jpeg',
            $file,
            '',
            0
        );
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    $picture = readfile('toto.gif'); // NOK {{Avoid the use of try-catch with a file open in try block}}
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    if ($file) {
        $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    if ($file) {
        $hello = 'Hello';
    } else {
        $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    if ($file) {
        $hello = 'Hello';
    } elseif ($file == 'file2') {
        $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    switch ($file) {
        case 'hello';
            $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
            break;
        case 'hello2';
            $helloBis = 'Hello BIS';
            break;
        default:
            $helloBis = 'Hello BIS';
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    switch ($file) {
        case 'hello';
            $hello = 'Hello';
            break;
        case 'hello2';
            $helloBis = 'Hello BIS';
            break;
        default:
            $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'toto';
    switch ($file) {
        case 'hello';
            $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
            break;
        case 'hello2';
            break;
        default:
            break;
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $file = 'file';
    for ($i = 0; $i < 10; ++$i) {
        foreach ($a as $b) {
            $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
        }
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $i = 0;
    while ($i < 10) {
        $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
        ++$i;
    }
} catch (Exception $e) {
    $error = $e;
}

try {
    $i = 0;
    do {
        $picture = fopen('myfile.txt', 'r'); // NOK {{Avoid the use of try-catch with a file open in try block}}
        ++$i;
    }
    while ($i < 10);
} catch (Exception $e) {
    $error = $e;
}

try {
    throw new SpecificException('Hello');
} catch (SpecificException $e) {
    $error = $e;
} finally {
    $error = $e;
}

try {
    throw new \Exception('Hello');
} catch (\Exception $e) {
    $error = $e;
}

// COMPLIANT
// (previously NPE)
function vq_cache_set_page(string $identifiant, string $content, string $slug): void {
    if(!is_user_logged_in())
    {
        global $wpdb;

        try
        {
            $wpdb->replace('commune_content', array('code_insee'=>$identifiant, 'content'=>$content, 'slug'=>$slug));
        }
        catch(Exception $e)
        {
            vq_log(level: 'warning', filename: basename(__FILE__), message: 'Failed to store commune page content in cache. ' . $e->getMessage());
        }
    }
}
