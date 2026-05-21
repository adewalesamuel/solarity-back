<?php

namespace Tests\Unit;

use App\Tuya\Tuya;
use Carbon\Carbon;
use Laravel\SerializableClosure\Signers\Hmac;
use Tests\TestCase;

class TuyaTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    // public function test_example(): void
    // {
    //     $this->assertTrue(true);
    // }

    public function test_getSignToString_returns_correct_string() {
        $tuya = new Tuya();
        $result = "GET" . "\n";
        $result .= "e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855" . "\n";
        $result .= "\n/?grant_type=1";

        $tuya->method = "GET";
        $path = '/?grant_type=1';

        $this->assertEquals($result, $tuya->getSignToString($path));
    }

    public function test_get_signature_return_hashed_string() {
        $tuya = new Tuya();
        $path = '/?grant_type=1';

        $signature = $tuya->getSignature($path);

        $this->assertIsString($signature);
    }

    public function test_get_signature_returns_correct_string() {
        $tuya = new Tuya();
        $path = '/v1.0/token?grant_type=1';

        $sign = $tuya->getSignature($path);
        $result = strtoupper(hash_hmac('sha256',$tuya->headers['client_id'] . $tuya->time .
        $tuya->getSignToString($path), $tuya->headers['secret']));

        $this->assertTrue(hash_equals($sign, $result));
    }

    public function test_access_token_returns_token() {
        $tuya = new Tuya();
        $response = $tuya->getAccessToken();

        $this->assertIsString($response);
    }

    public function test_get_device_list_returns_json() {
        $tuya = new Tuya();
        $response = $tuya->getDeviceList();

        $this->assertNotNull($response);
    }

 }
