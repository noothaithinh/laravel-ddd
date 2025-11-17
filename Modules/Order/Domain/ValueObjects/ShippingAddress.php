<?php

namespace Modules\Order\Domain\ValueObjects;

class ShippingAddress
{
    private function __construct(
        private string $street,
        private string $city,
        private string $state,
        private string $zipCode,
        private string $country
    ) {
        $this->validate();
    }

    public static function create(
        string $street,
        string $city,
        string $state,
        string $zipCode,
        string $country
    ): self {
        return new self($street, $city, $state, $zipCode, $country);
    }

    private function validate(): void
    {
        if (empty($this->street)) {
            throw new \InvalidArgumentException('Street cannot be empty');
        }

        if (empty($this->city)) {
            throw new \InvalidArgumentException('City cannot be empty');
        }

        if (empty($this->state)) {
            throw new \InvalidArgumentException('State cannot be empty');
        }

        if (empty($this->zipCode)) {
            throw new \InvalidArgumentException('Zip code cannot be empty');
        }

        if (empty($this->country)) {
            throw new \InvalidArgumentException('Country cannot be empty');
        }
    }

    public function street(): string
    {
        return $this->street;
    }

    public function city(): string
    {
        return $this->city;
    }

    public function state(): string
    {
        return $this->state;
    }

    public function zipCode(): string
    {
        return $this->zipCode;
    }

    public function country(): string
    {
        return $this->country;
    }

    public function fullAddress(): string
    {
        return "{$this->street}, {$this->city}, {$this->state} {$this->zipCode}, {$this->country}";
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'state' => $this->state,
            'zip_code' => $this->zipCode,
            'country' => $this->country,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['street'],
            $data['city'],
            $data['state'],
            $data['zip_code'],
            $data['country']
        );
    }
}
