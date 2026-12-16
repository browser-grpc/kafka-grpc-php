<?php
require __DIR__ . "/../vendor/autoload.php";

use Grpcdc\Codec;
use Grpcdc\Wire;

if (!class_exists(\Grpcdc\Eventbus::class) || !class_exists(\Grpcdc\EventbusGit::class)) {
    throw new RuntimeException("EventBus runtime did not load");
}
$frame = [Wire::FRAME_DATA, 17, "x\0y"];
if (Codec::decodeFrame(Codec::encodeFrame(...$frame)) !== $frame) {
    throw new RuntimeException("Binary frame mismatch");
}
$message = new KafkaPb\Record("k", "value", [new KafkaPb\Header("a", "b")]);
$bytes = $message->marshalDc();
$copy = (new $message())->unmarshalDc($bytes);
if (!$message->equals($copy) || $copy->marshalDc() !== $bytes) {
    throw new RuntimeException("Nested message mismatch");
}
