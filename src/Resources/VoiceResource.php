<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class VoiceResource extends Resource
{
    /**
     * Get available voice options for a language.
     */
    public function options(string $language): array
    {
        return $this->http->get("voice-options/{$language}");
    }

    /**
     * Test voice synthesis.
     */
    public function testSynthesis(array $data): array
    {
        return $this->http->post('test-voice-synthesis', $data);
    }

    public function callRecording(string $uuid, array $query): string
    {
        return $this->http->download("voice/calls/{$uuid}/recording", $query);
    }

    public function pbx(array $query = []): array
    {
        return $this->http->get('voice/pbx', $query);
    }

    public function activatePbx(array $data = []): array
    {
        return $this->http->post('voice/pbx/activate', $data);
    }

    public function updatePbx(array $data = []): array
    {
        return $this->http->put('voice/pbx', $data);
    }

    public function deactivatePbx(array $data = []): array
    {
        return $this->http->post('voice/pbx/deactivate', $data);
    }

    public function lines(array $query = []): array
    {
        return $this->http->get('voice/lines', $query);
    }

    public function createLine(array $data): array
    {
        return $this->http->post('voice/lines', $data);
    }

    public function getLine(string $uuid, array $query = []): array
    {
        return $this->http->get("voice/lines/{$uuid}", $query);
    }

    public function updateLine(string $uuid, array $data): array
    {
        return $this->http->put("voice/lines/{$uuid}", $data);
    }

    public function deleteLine(string $uuid, array $data = []): array
    {
        return $this->http->delete("voice/lines/{$uuid}", $data);
    }

    public function extensions(array $query = []): array
    {
        return $this->http->get('voice/extensions', $query);
    }

    public function createExtension(array $data = []): array
    {
        return $this->http->post('voice/extensions', $data);
    }

    public function getExtension(string $uuid, array $query = []): array
    {
        return $this->http->get("voice/extensions/{$uuid}", $query);
    }

    public function updateExtension(string $uuid, array $data = []): array
    {
        return $this->http->put("voice/extensions/{$uuid}", $data);
    }

    public function deleteExtension(string $uuid, array $data = []): array
    {
        return $this->http->delete("voice/extensions/{$uuid}", $data);
    }

    public function assistants(array $query = []): array
    {
        return $this->http->get('voice/assistants', $query);
    }

    public function updateAssistant(string $uuid, array $data): array
    {
        return $this->http->put("voice/assistants/{$uuid}", $data);
    }

    public function recordingRules(array $query = []): array
    {
        return $this->http->get('voice/recording-rules', $query);
    }

    public function updateRecordingRules(array $data): array
    {
        return $this->http->put('voice/recording-rules', $data);
    }

    public function updateExtensionRecordingRule(string $uuid, array $data): array
    {
        return $this->http->put("voice/extensions/{$uuid}/recording-rule", $data);
    }

    public function extensionCredentials(string $uuid, array $query = []): array
    {
        return $this->http->get("voice/extensions/{$uuid}/credentials", $query);
    }

    public function calls(array $query = []): array
    {
        return $this->http->get('voice/calls', $query);
    }

    public function callStats(array $query = []): array
    {
        return $this->http->get('voice/calls/stats', $query);
    }

    public function getCall(string $uuid, array $query = []): array
    {
        return $this->http->get("voice/calls/{$uuid}", $query);
    }

    public function addTransferNote(string $uuid, array $data): array
    {
        return $this->http->post("voice/calls/{$uuid}/transfer-note", $data);
    }

    public function queues(array $query = []): array
    {
        return $this->http->get('voice/queues', $query);
    }

    public function createQueue(array $data): array
    {
        return $this->http->post('voice/queues', $data);
    }

    public function updateQueue(string $uuid, array $data): array
    {
        return $this->http->put("voice/queues/{$uuid}", $data);
    }

    public function deleteQueue(string $uuid, array $data = []): array
    {
        return $this->http->delete("voice/queues/{$uuid}", $data);
    }

    public function setExtensionPresence(string $uuid, array $data): array
    {
        return $this->http->put("voice/extensions/{$uuid}/presence", $data);
    }

    public function callbacks(array $query = []): array
    {
        return $this->http->get('voice/callbacks', $query);
    }

    public function createCallback(array $data): array
    {
        return $this->http->post('voice/callbacks', $data);
    }

    public function updateCallback(string $uuid, array $data): array
    {
        return $this->http->put("voice/callbacks/{$uuid}", $data);
    }

    public function voicemails(array $query = []): array
    {
        return $this->http->get('voice/voicemails', $query);
    }

    public function markVoicemailRead(string $uuid, array $data): array
    {
        return $this->http->put("voice/voicemails/{$uuid}", $data);
    }

    public function voicemailRecording(string $uuid, array $query = []): string
    {
        return $this->http->download("voice/voicemails/{$uuid}/recording", $query);
    }

    public function previewGreeting(array $data): array
    {
        return $this->http->post('voice/greeting/preview', $data);
    }

    public function hours(array $query = []): array
    {
        return $this->http->get('voice/hours', $query);
    }

    public function updateHours(array $data): array
    {
        return $this->http->put('voice/hours', $data);
    }

    public function setForcedClosed(array $data): array
    {
        return $this->http->put('voice/hours/forced-closed', $data);
    }
}
