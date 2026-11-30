<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class PhoneResource extends Resource
{
    public function issueSsoToken(array $data = []): array
    {
        return $this->http->post('phone/sso-token', $data);
    }

    public function registerDevice(string $deviceUuid, array $data): array
    {
        return $this->http->put("phone/devices/{$deviceUuid}", $data);
    }

    public function deleteDevice(string $deviceUuid, array $data = []): array
    {
        return $this->http->delete("phone/devices/{$deviceUuid}", $data);
    }

    public function deviceCredentials(string $deviceUuid, array $query = []): array
    {
        return $this->http->get("phone/devices/{$deviceUuid}/credentials", $query);
    }

    public function getCall(string $callUuid, array $query = []): array
    {
        return $this->http->get("phone/calls/{$callUuid}", $query);
    }

    public function claimCall(string $callUuid, array $data): array
    {
        return $this->http->post("phone/calls/{$callUuid}/claim", $data);
    }

    public function recordCallEvent(string $callUuid, array $data): array
    {
        return $this->http->post("phone/calls/{$callUuid}/events", $data);
    }

    public function mobileForwarding(array $query = []): array
    {
        return $this->http->get('phone/mobile-forwarding', $query);
    }

    public function updateMobileForwarding(array $data = []): array
    {
        return $this->http->put('phone/mobile-forwarding', $data);
    }

    public function callRecordingSettings(array $query = []): array
    {
        return $this->http->get('phone/call-recording', $query);
    }

    public function updateCallRecordingSettings(array $data): array
    {
        return $this->http->put('phone/call-recording', $data);
    }

    public function registerAlertDevice(string $deviceUuid, array $data): array
    {
        return $this->http->put("phone/alert-devices/{$deviceUuid}", $data);
    }

    public function deleteAlertDevice(string $deviceUuid, array $data = []): array
    {
        return $this->http->delete("phone/alert-devices/{$deviceUuid}", $data);
    }

    public function getVoiceCall(string $voiceCallUuid, array $query = []): array
    {
        return $this->http->get("phone/voice-calls/{$voiceCallUuid}", $query);
    }
}
