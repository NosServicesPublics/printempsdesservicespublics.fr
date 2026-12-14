<?php

/**
 * Orgas Import Script - Updated for local files
 *
 * This script parses the orgas.php file, extracts organization data,
 * and populates the site's orgas structure field using local logo files.
 */

// Initialize Kirby
$kirbyConfig = include __DIR__ . '/../../../../kirby.config.php';
$kirby = new Kirby($kirbyConfig);
$kirby->impersonate('kirby');
// Helper function to add to structure
function addToStructure($page, $field, $data = array())
{
    // Get raw field content first
  $currentContent = $page->content()->get($field)->value();

    // Initialize field data array
  $fieldData = [];

    // If there's existing content, decode it
  if (!empty($currentContent)) {
    $fieldData = yaml::decode($currentContent);
    if (!is_array($fieldData)) {
      $fieldData = [];
    }
  }

    // Check if entry already exists
  foreach ($fieldData as $entry) {
    if (isset($entry['name']) && $entry['name'] === $data['name']) {
      echo "Organization '{$data['name']}' already exists, skipping...\n";
      return false;
    }
  }

  try {
    // Add new entry
    dump('---------');
    dump($fieldData);
    dump($data);
    $fieldData[] = $data;
    dump('--');
    dump($fieldData);

    // Encode the updated field data
    $updatedContent = yaml::encode($fieldData);

    $page->update([$field => $updatedContent]);

    // Verify the update
    if ($page->content()->get($field)->value() !== $updatedContent) {
      throw new Exception("Update verification failed");
    }

    return true;
  } catch (Exception $e) {
    echo "Error updating structure: " . $e->getMessage() . "\n";
    return false;
  }
}

// Helper function to create a sanitized filename
function sanitizeFilename($name)
{
  // Remove special characters, replace spaces with hyphens
  $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', str_replace(' ', '-', strtolower($name)));
  return $filename;
}

// Path to orgas.php file
$orgasFilePath = __DIR__ . '/../snippets/blocks/orgas.php';

// Check if file exists
if (!file_exists($orgasFilePath)) {
  die("Error: orgas.php file not found at {$orgasFilePath}\n");
}

// Get site page
$site = $kirby->site();

// Read the file content
$html = file_get_contents($orgasFilePath);

// Create temporary HTML file for loading with DOMDocument
$tempFile = tempnam(sys_get_temp_dir(), 'orgas');
file_put_contents($tempFile, $html);

// Load HTML with DOMDocument
$doc = new DOMDocument();
libxml_use_internal_errors(true); // Suppress HTML5 parsing errors
$doc->loadHTMLFile($tempFile);
libxml_clear_errors();

// Create XPath object
$xpath = new DOMXPath($doc);

// Find all organization cards
$cards = $xpath->query('//a[contains(@class, "psp-organisation-card")]');

// Counter for imported organizations
$importedCount = 0;
$skippedCount = 0;

echo "Starting import of " . $cards->length . " organizations...\n";

// Collect all entries first
$newEntries = [];
$uploadedFiles = [];

// Process each card
foreach ($cards as $card) {
    try {
        // Extract URL and name
        $url = $card->getAttribute('href');
        $figcaption = $xpath->query('.//figcaption//p', $card)->item(0);
        $name = $figcaption ? trim($figcaption->textContent) : '';

        // Skip if no image
        $img = $xpath->query('.//img', $card)->item(0);
        if (!$img) {
            echo "No image found for organization '{$name}', skipping...\n";
            continue;
        }

        $imgSrc = $img->getAttribute('src');
        preg_match('|/assets/orgas/([^?\s]+)|', $imgSrc, $matches);
        if (empty($matches[1])) {
            echo "Could not parse image path for '{$name}', skipping...\n";
            continue;
        }

        $imgRelativePath = $matches[1];
        $localImgPath = __DIR__ .  '/../../../../www/assets/orgas/' . $imgRelativePath;

        if (!file_exists($localImgPath)) {
            echo "Local image file not found at {$localImgPath}, skipping...\n";
            continue;
        }

        // Prepare the entry data
        $entryData = [
            'name' => $name,
            'url' => $url,
            'logo' => null // Will be updated after file upload
        ];

        // Get file extension and create sanitized filename
        $fileInfo = pathinfo($localImgPath);
        $extension = isset($fileInfo['extension']) ? $fileInfo['extension'] : 'jpg';
        $safeFilename = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '', $name);
        $safeFilename = preg_replace('/\s+/', '-', $safeFilename);
        $safeFilename = preg_replace('/[^a-zA-Z0-9\-\.]/', '', $safeFilename);
        $safeFilename = strtolower($safeFilename);
        $filename = $safeFilename . '.' . $extension;

        // Only upload if file doesn't exist
        if (!$site->file($filename)) {
            try {
                // Verify file
                if (!is_readable($localImgPath) || filesize($localImgPath) === 0) {
                    throw new Exception("File is not readable or empty");
                }

                // Check MIME type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($localImgPath);
                if (!str_starts_with($mimeType, 'image/')) {
                    throw new Exception("Not an image file");
                }

                // Upload file
                $file = $site->createFile([
                    'source'   => $localImgPath,
                    'template' => 'image',
                    'filename' => $filename,
                    'content'  => [
                        'alt' => 'Logo ' . $name
                    ]
                ]);

                if ($file) {
                    $entryData['logo'] = $file->uuid()->toString();
                    $uploadedFiles[] = $filename;
                    echo "Uploaded: {$filename}\n";
                }
            } catch (Exception $e) {
                echo "Error uploading {$filename}: " . $e->getMessage() . "\n";
            }
        } else {
            // If file exists, get its UUID
            $existingFile = $site->file($filename);
            if ($existingFile) {
                $entryData['logo'] = $existingFile->uuid()->toString();
            }
        }

        // Add to new entries array
        $newEntries[] = $entryData;
        
    } catch (Exception $e) {
        echo "Error processing card: " . $e->getMessage() . "\n";
    }
}

echo "Uploaded " . count($uploadedFiles) . " files\n";
echo "Processing " . count($newEntries) . " entries...\n";

// Get existing entries
$existingContent = $site->content()->get('orgas')->value();
$existingEntries = !empty($existingContent) ? yaml::decode($existingContent) : [];
if (!is_array($existingEntries)) {
    $existingEntries = [];
}

// Filter out duplicates
$finalEntries = $existingEntries;
foreach ($newEntries as $newEntry) {
    $exists = false;
    foreach ($existingEntries as $existing) {
        if (isset($existing['name']) && $existing['name'] === $newEntry['name']) {
            $exists = true;
            break;
        }
    }
    if (!$exists) {
        $finalEntries[] = $newEntry;
    }
}

// Update the structure in one go
try {
    $site->update([
        'orgas' => yaml::encode($finalEntries)
    ]);
    echo "Successfully updated structure with " . (count($finalEntries) - count($existingEntries)) . " new entries\n";
} catch (Exception $e) {
    echo "Error updating structure: " . $e->getMessage() . "\n";
}

// Clean up
unlink($tempFile);

echo "Import complete! Imported: {$importedCount}, Skipped: {$skippedCount}\n";
