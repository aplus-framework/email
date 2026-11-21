<?php declare(strict_types=1);
/*
 * This file is part of Aplus Framework Email Library.
 *
 * (c) Natan Felles <natanfelles@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace Aplus\Email;

use LogicException;

class Attachment
{
    protected string $filename;
    protected ?string $name;
    protected ?string $mimeType;
    protected ?int $size;

    public function __construct(
        string $filename,
        ?string $name = null,
        ?string $mimeType = null,
        ?int $size = null,
    ) {
        $this->setFilename($filename);
        $this->setName($name);
        $this->setMimeType($mimeType);
        $this->setSize($size);
    }

    public function setFilename(string $filename) : static
    {
        if (!\is_file($filename)) {
            throw new LogicException('Attachment file not found: ' . $filename);
        }
        $this->filename = $filename;
        return $this;
    }

    public function getFilename() : string
    {
        return $this->filename;
    }

    public function setName(?string $name) : static
    {
        $this->name = $name;
        return $this;
    }

    public function getName() : string
    {
        $name = $this->name ?? \pathinfo($this->getFilename(), \PATHINFO_BASENAME);
        $name = \preg_replace('/[\r\n]/', '', $name);
        return \str_replace(['"', '\\'], '', $name);
    }

    public function setMimeType(?string $mimeType) : static
    {
        if ($mimeType !== null
            && !\preg_match('/^[a-z0-9\-]+\/[a-z0-9\-\+\.]+$/i', $mimeType)
        ) {
            throw new LogicException('Invalid MIME type: ' . $mimeType);
        }
        $this->mimeType = $mimeType;
        return $this;
    }

    public function getMimeType() : ?string
    {
        if (isset($this->mimeType)) {
            return $this->mimeType;
        }
        return \mime_content_type($this->getFilename()) ?: 'application/octet-stream';
    }

    public function setSize(?int $size) : static
    {
        $this->size = $size;
        return $this;
    }

    public function getSize() : ?int
    {
        if (isset($this->size)) {
            return $this->size;
        }
        return \filesize($this->getFilename()); // @phpstan-ignore-line
    }

    public function getContents() : string
    {
        return \file_get_contents($this->getFilename()); // @phpstan-ignore-line
    }

    public function getBase64Contents() : string
    {
        return \base64_encode($this->getContents());
    }

    /**
     * @param int<1,max> $length
     * @param string $separator
     *
     * @return string
     */
    public function getBase64SplitContents(int $length = 76, string $separator = "\r\n") : string
    {
        return \chunk_split($this->getBase64Contents(), $length, $separator);
    }
}
