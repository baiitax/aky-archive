<?php

class FileUpload {
    private $root_path;

    /**
     * @param string $root_path The absolute path to the project's web root.
     */
    public function __construct(string $root_path) {
        // Ensure base path ends with a slash
        $this->root_path = rtrim($root_path, '/') . '/';
    }

    /**
     * Handles a single file upload with validation.
     *
     * @param string $file_input_name The name of the file input in $_FILES.
     * @param string $sub_dir The subdirectory within the 'uploads' folder (e.g., 'meetings', 'press').
     * @param array $allowed_extensions An array of allowed file extensions (e.g., ['jpg', 'pdf']).
     * @param int $max_size_mb The maximum allowed file size in megabytes.
     * @param string $current_path The path of the current file to be replaced (optional).
     * @return string|null The new relative path, current path if no file, or null on error.
     */
    public function handle(string $file_input_name, string $sub_dir, array $allowed_extensions, string $current_path = '', int $max_size_mb = 5, ?int $index = null): ?string {
        $file_data = null;
        if ($index !== null && isset($_FILES[$file_input_name]['name'][$index])) {
            // Handle file from a multiple-file input array
            foreach ($_FILES[$file_input_name] as $key => $values) {
                $file_data[$key] = $values[$index];
            }
        } elseif ($index === null && isset($_FILES[$file_input_name])) {
            // Handle a single file input
            $file_data = $_FILES[$file_input_name];
        }

        if ($file_data === null || $file_data['error'] !== UPLOAD_ERR_OK) {
            // No new file uploaded or an error occurred, return the existing path.
            return $current_path;
        }

        $upload_dir = $this->root_path . 'uploads/' . rtrim($sub_dir, '/') . '/';
        if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            $_SESSION['error_message'] = "Failed to create upload directory: " . htmlspecialchars($upload_dir);
            return null;
        }

        $file_tmp_path = $file_data['tmp_name'];
        $file_name = basename($file_data['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            $_SESSION['error_message'] = "Invalid file type. Allowed types are: " . implode(', ', $allowed_extensions);
            return null;
        }

        if ($file_data['size'] > ($max_size_mb * 1024 * 1024)) {
            $_SESSION['error_message'] = "File is too large. Maximum size is " . $max_size_mb . "MB.";
            return null;
        }

        // Sanitize filename and create a unique name
        $safe_filename = preg_replace('/[^A-Za-z0-9.\-]/', '_', pathinfo($file_name, PATHINFO_FILENAME));
        $new_file_name = uniqid() . '-' . $safe_filename . '.' . $file_ext;
        $dest_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            // Delete the old file if a new one is successfully uploaded
            if (!empty($current_path)) {
                $this->delete($current_path);
            }
            return 'uploads/' . trim($sub_dir, '/') . '/' . $new_file_name;
        }

        $_SESSION['error_message'] = "Failed to move uploaded file.";
        return null;
    }

    /**
     * Handles multiple gallery file uploads.
     *
     * @param string $file_input_name The name of the file input for the gallery.
     * @param string $sub_dir The subdirectory within 'uploads'.
     * @param array $allowed_extensions An array of allowed file extensions.
     * @param string $current_gallery_json The existing gallery data as a JSON string.
     * @return string|null The updated gallery data as a JSON string, or null on error.
     */
    public function handleGallery(string $file_input_name, string $sub_dir, array $allowed_extensions, string $current_gallery_json = '[]'): ?string {
        $upload_dir = $this->root_path . 'uploads/' . rtrim($sub_dir, '/') . '/';
        if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            $_SESSION['error_message'] = "Failed to create gallery directory.";
            return null;
        }

        $uploaded_paths = json_decode($current_gallery_json, true) ?: [];
        if (isset($_FILES[$file_input_name]) && is_array($_FILES[$file_input_name]['name'])) {
            $file_count = count($_FILES[$file_input_name]['name']);
            for ($i = 0; $i < $file_count; $i++) {
                if ($_FILES[$file_input_name]['error'][$i] === UPLOAD_ERR_OK) {
                    $file_tmp_path = $_FILES[$file_input_name]['tmp_name'][$i];
                    $file_name = basename($_FILES[$file_input_name]['name'][$i]);
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if (!in_array($file_ext, $allowed_extensions)) {
                        continue; // Skip invalid file types in a gallery upload
                    }

                    $safe_filename = preg_replace('/[^A-Za-z0-9.\-]/', '_', pathinfo($file_name, PATHINFO_FILENAME));
                    $new_file_name = uniqid() . '-' . $safe_filename . '.' . $file_ext;
                    $dest_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp_path, $dest_path)) {
                        $uploaded_paths[] = 'uploads/' . trim($sub_dir, '/') . '/' . $new_file_name;
                    }
                }
            }
        }
        return json_encode($uploaded_paths);
    }

    /**
     * Deletes a file or an array of files from the server.
     *
     * @param string|array|null $paths A single path or an array of paths relative to the web root.
     */
    public function delete($paths) {
        if (empty($paths)) {
            return;
        }

        if (is_string($paths)) {
            $json_decoded = json_decode($paths, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json_decoded)) {
                // It's a JSON string of paths
                $paths = $json_decoded;
            } else {
                // It's a single path string
                $paths = [$paths];
            }
        }

        if (!is_array($paths)) {
            return;
        }

        foreach ($paths as $path) {
            if (!empty($path) && file_exists($this->root_path . $path)) {
                @unlink($this->root_path . $path);
            }
        }
    }
}