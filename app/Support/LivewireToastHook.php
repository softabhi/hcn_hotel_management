<?php

namespace App\Support;

use Livewire\ComponentHook;
use Livewire\Features\SupportEvents\Event as LivewireEvent;

class LivewireToastHook extends ComponentHook
{
    private ?string $initialFlash = null;

    private ?string $initialError = null;

    private bool $actionExecuted = false;

    public function hydrate(): void
    {
        $this->initialFlash = $this->firstNonEmpty(['flashMessage', 'successMessage', 'statusMessage', 'statusNotice']);
        $this->initialError = $this->readStringProp('errorMessage');
        $this->actionExecuted = false;
    }

    public function call($method): void
    {
        $methodName = (string) $method;
        if ($methodName !== '' && ! str_starts_with($methodName, '$') && ! str_starts_with($methodName, '__')) {
            $this->actionExecuted = true;
            $this->resetNullableProp('flashMessage');
            $this->resetNullableProp('successMessage');
            $this->resetNullableProp('statusMessage');
            $this->resetNullableProp('statusNotice');
            $this->resetNullableProp('errorMessage');
        }
    }

    public function dehydrate($context): void
    {
        $error = $this->readStringProp('errorMessage');
        $flash = $this->firstNonEmpty(['flashMessage', 'successMessage', 'statusMessage', 'statusNotice']);

        if ($error !== null && ($this->actionExecuted || $error !== $this->initialError)) {
            $context->pushEffect('dispatches', (new LivewireEvent('hcn-toast', [
                'type' => 'error',
                'title' => 'Action Failed',
                'message' => $error,
            ]))->serialize());
        } elseif (! $context->isMounting() && $this->actionExecuted && method_exists($this->component, 'getErrorBag') && $this->component->getErrorBag()->any()) {
            $firstValidationError = trim((string) $this->component->getErrorBag()->first());
            if ($firstValidationError !== '') {
                $context->pushEffect('dispatches', (new LivewireEvent('hcn-toast', [
                    'type' => 'warning',
                    'title' => 'Please Check Fields',
                    'message' => $firstValidationError,
                ]))->serialize());
            }
        }

        if ($flash !== null && ($this->actionExecuted || $flash !== $this->initialFlash)) {
            $looksLikeError = (bool) preg_match('/^(error\b|failed\b|invalid\b|unable\b|cannot\b)/i', $flash);
            $context->pushEffect('dispatches', (new LivewireEvent('hcn-toast', [
                'type' => $looksLikeError ? 'error' : 'success',
                'title' => $looksLikeError ? 'Action Failed' : 'Saved & Synced',
                'message' => $flash,
            ]))->serialize());
        }
    }

    /**
     * @param  list<string>  $names
     */
    private function firstNonEmpty(array $names): ?string
    {
        foreach ($names as $name) {
            $val = $this->readStringProp($name);
            if ($val !== null) {
                return $val;
            }
        }

        return null;
    }

    private function readStringProp(string $prop): ?string
    {
        if (! is_object($this->component) || ! property_exists($this->component, $prop)) {
            return null;
        }

        try {
            $rp = new \ReflectionProperty($this->component, $prop);
            if (! $rp->isPublic() || ! $rp->isInitialized($this->component)) {
                return null;
            }
            $raw = $rp->getValue($this->component);
            if (! is_scalar($raw)) {
                return null;
            }
            $trimmed = trim((string) $raw);

            return $trimmed !== '' ? $trimmed : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function resetNullableProp(string $prop): void
    {
        if (! is_object($this->component) || ! property_exists($this->component, $prop)) {
            return;
        }

        try {
            $rp = new \ReflectionProperty($this->component, $prop);
            if (! $rp->isPublic() || ! $rp->isInitialized($this->component)) {
                return;
            }
            $type = $rp->getType();
            if ($type === null || $type->allowsNull()) {
                $rp->setValue($this->component, null);
            } elseif ($type instanceof \ReflectionNamedType && $type->getName() === 'string') {
                $rp->setValue($this->component, '');
            }
        } catch (\Throwable) {
            // Ignore non-writable properties safely
        }
    }
}
