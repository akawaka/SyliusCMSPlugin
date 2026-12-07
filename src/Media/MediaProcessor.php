<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Media;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use Sylius\Component\Core\Uploader\ImageUploaderInterface;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/** Reads the metadata of the file attached to a media and stores it. */
final class MediaProcessor
{
    public function __construct(private readonly ImageUploaderInterface $uploader)
    {
    }

    public function process(MediaInterface $media): void
    {
        $file = $media->getFile();
        if (!$file instanceof File) {
            return;
        }

        $media->setMimeType($file->getMimeType());
        $media->setSize(false !== $file->getSize() ? $file->getSize() : null);

        $dimensions = @getimagesize($file->getPathname());
        if (false !== $dimensions) {
            $media->setWidth($dimensions[0]);
            $media->setHeight($dimensions[1]);
        }

        if (null === $media->getName() || '' === $media->getName()) {
            $original = $file instanceof UploadedFile ? $file->getClientOriginalName() : $file->getFilename();
            $media->setName(pathinfo($original, \PATHINFO_FILENAME));
        }

        $this->uploader->upload($media);
        $media->setFile(null);
    }
}
