<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * Stores user-uploaded images (movie posters, avatars) under the public uploads directory.
 *
 * Security notes:
 *  - the stored name is built from a slug of the original name + random suffix, so users cannot
 *    overwrite each other's files or inject paths;
 *  - the extension comes from the *detected* MIME type (guessExtension), not the client's filename;
 *  - type/size are validated before this is called (Image constraint in the form types).
 */
final class ImageUploader
{
    public const POSTERS = 'posters';
    public const AVATARS = 'avatars';

    public function __construct(
        #[Autowire('%app.upload_dir%')]
        private readonly string $uploadDir,
        private readonly SluggerInterface $slugger,
        private readonly Filesystem $filesystem,
    ) {
    }

    /**
     * @param self::POSTERS|self::AVATARS $folder
     *
     * @return string path relative to the uploads directory, e.g. "posters/heat-3fa9c2.jpg"
     *
     * @throws FileException when the file cannot be moved
     */
    public function upload(UploadedFile $file, string $folder): string
    {
        $base = $this->slugger->slug(pathinfo($file->getClientOriginalName(), \PATHINFO_FILENAME))->lower()->truncate(40)->toString();
        $name = \sprintf('%s-%s.%s', '' !== $base ? $base : 'image', bin2hex(random_bytes(6)), $file->guessExtension() ?? 'bin');

        $file->move($this->uploadDir.'/'.$folder, $name);

        return $folder.'/'.$name;
    }

    /**
     * Replaces an old upload with a new one, deleting the old file only after the new one is stored.
     *
     * @param self::POSTERS|self::AVATARS $folder
     */
    public function replace(?string $oldRelativePath, UploadedFile $file, string $folder): string
    {
        $new = $this->upload($file, $folder);
        $this->remove($oldRelativePath);

        return $new;
    }

    public function remove(?string $relativePath): void
    {
        // Ignore empty values and anything that tries to climb out of the uploads directory.
        if (null === $relativePath || '' === $relativePath || str_contains($relativePath, '..')) {
            return;
        }

        $this->filesystem->remove($this->uploadDir.'/'.$relativePath);
    }
}
