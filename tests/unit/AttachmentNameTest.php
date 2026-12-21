<?php

declare(strict_types=1);

namespace PhpImap;

use PHPUnit\Framework\TestCase;

final class AttachmentNameTest extends TestCase
{
    public function testTruncationKeepsUtf8CharactersWholeBeforeSuffixAndExtension(): void
    {
        $mailbox = new class() extends Mailbox {
            public function __construct()
            {
            }

            public function fit(string $directory, string $name, string $suffix): string
            {
                return $this->fitAttachmentFileSystemNameToPathLimit($directory, $name, $suffix);
            }
        };

        $directory = 'files';
        $suffix = ' (1)';
        $limit = Mailbox::MAX_LENGTH_FILEPATH - \strlen($directory.DIRECTORY_SEPARATOR.$suffix.'.pdf');
        $prefix = \str_repeat('a', $limit - 2);
        $this->assertSame($prefix.' (1).pdf', $mailbox->fit($directory, $prefix.'日.pdf', $suffix));
        $this->assertSame($prefix.'é (1).pdf', $mailbox->fit($directory, $prefix.'éx.pdf', $suffix));
        $this->assertSame($prefix.'ab (1).pdf', $mailbox->fit($directory, $prefix.'abc.pdf', $suffix));

        $longDirectory = \str_repeat('a', Mailbox::MAX_LENGTH_FILEPATH - 6);
        $this->assertSame('_.pdf', $mailbox->fit($longDirectory, '日.pdf', ''));
        $this->assertSame("\xFF.pdf", $mailbox->fit($longDirectory, "\xFFx.pdf", ''));
    }
}
