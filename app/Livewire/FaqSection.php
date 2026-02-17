<?php

namespace App\Livewire;

use Livewire\Component;

class FaqSection extends Component
{
    public array $faqs = [];

    // Default FAQs
    protected array $defaultFaqs = [
        [
            'question' => 'Can I cancel or change my flight?',
            'answer' => 'Yes! You can cancel or change your flight depending on the airline’s policies. Some changes may incur additional fees. Check your booking details for full information.',
        ],
        [
            'question' => 'How do I use my travel credits?',
            'answer' => 'Travel credits can be applied to your next booking. During checkout, select "Use Credits" and the credit amount will be deducted from your total.',
        ],
        [
            'question' => 'What payment methods do you accept?',
            'answer' => 'We accept all major credit/debit cards, PayPal, and selected local payment options depending on your country.',
        ],
        [
            'question' => 'How do I access my booking details?',
            'answer' => 'You can view and manage all your bookings by logging into your account. Your trips appear under the "My Bookings" section.',
        ],
        [
            'question' => 'Do you offer travel insurance?',
            'answer' => 'Yes, we offer optional travel insurance for flights and packages. You can add it during checkout.',
        ],
        [
            'question' => 'How can I contact support?',
            'answer' => 'Our support team is available 24/7 via chat, email, or phone. You can also contact support through your account dashboard.',
        ],
    ];

    public function mount($faqs = null)
    {
        // If $faqs is passed → use those
        // Else use default FAQs
        $this->faqs = !empty($faqs) ? $faqs : $this->defaultFaqs;
    }

    public function render()
    {
        return view('livewire.faq-section');
    }
}