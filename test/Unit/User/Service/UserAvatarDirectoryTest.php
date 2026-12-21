<?php

declare(strict_types=1);

namespace ApiTest\Unit\User\Service;

use Api\User\Service\UserAvatarService;
use Core\User\Entity\User;
use Core\User\Repository\UserAvatarRepository;
use Laminas\Diactoros\UploadedFile;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

use function file_put_contents;
use function is_dir;
use function is_file;
use function sys_get_temp_dir;
use function tempnam;
use function uniqid;

use const UPLOAD_ERR_OK;

/**
 * Uses a real folder: the upload folder may not exist before the first avatar is saved.
 */
class UserAvatarDirectoryTest extends TestCase
{
    private string $root;
    private string $uploadPath;

    protected function setUp(): void
    {
        $this->root       = sys_get_temp_dir() . '/dotkernel-api-avatar-' . uniqid();
        $this->uploadPath = $this->root . '/uploads/user';
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->root);
    }

    public function testSaveAvatarCreatesAMissingUploadFolderAndDeleteAvatarRemovesTheFile(): void
    {
        $this->assertFalse(is_dir($this->uploadPath));

        $subject = new UserAvatarService(
            $this->createStub(UserAvatarRepository::class),
            ['uploads' => ['user' => ['path' => $this->uploadPath]]],
        );

        $user   = new User();
        $avatar = $subject->saveAvatar($user, $this->createUploadedFile());
        $user->setAvatar($avatar);

        $userDirectory = $this->uploadPath . '/' . $user->getId()->toString() . '/';
        $this->assertTrue(is_file($userDirectory . $avatar->getName()));

        $subject->deleteAvatar($user);

        $this->assertFalse(is_file($userDirectory . $avatar->getName()));
        $this->assertFalse(is_dir($userDirectory));
    }

    private function createUploadedFile(): UploadedFile
    {
        $file = (string) tempnam(sys_get_temp_dir(), 'avatar');
        file_put_contents($file, 'image');

        return new UploadedFile($file, 5, UPLOAD_ERR_OK, 'avatar.png', 'image/png');
    }
}
