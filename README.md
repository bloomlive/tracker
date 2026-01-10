# Where Are You? - Real-time Location Tracker

A romantic location tracking web application built with Laravel and Livewire that displays real-time location updates from Home Assistant. Perfect for keeping loved ones connected by sharing your location.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-11-red.svg)
![Livewire](https://img.shields.io/badge/Livewire-3-pink.svg)

## ✨ Features

- 🗺️ **Real-time location tracking** - Updates every 5 minutes from Home Assistant
- 💝 **Romantic design** - Beautiful gradient UI with heart marker
- 📱 **Mobile responsive** - Optimized for all screen sizes
- ⏱️ **Time counter** - Shows time since a specific date
- 🎯 **GPS accuracy display** - Shows location accuracy radius
- 🔴 **Live status indicator** - Animated live tracking badge
- 🗺️ **Interactive map** - Powered by Leaflet and OpenStreetMap

## 🛠️ Tech Stack

- **Backend**: Laravel
- **Frontend**: Livewire 3, Tailwind CSS
- **Maps**: Leaflet.js with OpenStreetMap
- **IoT Integration**: Home Assistant REST API
- **Real-time Updates**: Livewire polling

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- Database
- Home Assistant instance with device tracker integration

## 🚀 Installation

### 1. Clone the repository
```bash
git clone https://github.com/yourusername/where-are-you.git
cd where-are-you
```

### 2. Install dependencies
```bash
composer install
npm install && npm run build
```

### 3. Environment setup

Copy the example environment file:
```bash
cp .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

### 4. Database setup

Run migrations:
```bash
php artisan migrate
```

### 5. Set up Home Assistant

#### Get Long-Lived Access Token

1. Log into Home Assistant
2. Click on your profile (bottom left)
3. Scroll to "Long-Lived Access Tokens"
4. Click "Create Token"
5. Give it a name (e.g., "Location Tracker")
6. Copy the token and add to `.env`

#### Find your device tracker entity

1. Go to Developer Tools → States in Home Assistant
2. Search for your phone (e.g., `device_tracker.your_phone_name`)
3. Copy the entity ID to `.env`

#### Configure Automation (Option 1: Webhook - Recommended)

Add to your Home Assistant `configuration.yaml`:
```yaml
rest_command:
  send_location:
    url: "https://your-domain.com/webhook/location"
    method: POST
    headers:
      Content-Type: "application/json"
      X-Webhook-Token: "your-secret-token-here"
    payload: >-
      {
        "latitude": {{ state_attr('device_tracker.your_phone_name', 'latitude') }},
        "longitude": {{ state_attr('device_tracker.your_phone_name', 'longitude') }},
        "accuracy": {{ state_attr('device_tracker.your_phone_name', 'gps_accuracy') | default(0) }},
        "battery_level": {{ state_attr('device_tracker.your_phone_name', 'battery_level') | default(0) }}
      }
```

Create automation in Home Assistant (Settings → Automations):
```yaml
alias: Send Location to Laravel
trigger:
  - platform: time_pattern
    minutes: /5
  - platform: state
    entity_id: device_tracker.your_phone_name
    attribute: latitude
condition:
  - condition: template
    value_template: "{{ states('device_tracker.your_phone_name') not in ['unavailable', 'unknown'] }}"
action:
  - service: rest_command.send_location
mode: single
```

#### Configure Polling (Option 2: Alternative)

If you prefer polling instead of webhooks, run:
```bash
php artisan location:fetch
```

Add to scheduler by uncommenting in `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('location:fetch')->everyFiveMinutes();
}
```

Then run the scheduler:
```bash
php artisan schedule:work
```

### 6. Generate webhook token (if using webhooks)
```bash
php artisan tinker
>>> Str::random(64)
```

Add the generated token to `.env`:
```env
HOMEASSISTANT_WEBHOOK_TOKEN=your_generated_token_here
```

### 7. Start the application
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your location tracker!

## 🔧 Configuration

### Customization

Edit the `.env` file to personalize:

- `YOUR_NAME` - Your name displayed on the site
- `PARTNER_NAME` - Your partner's name
- `DATETIME_SINCE_APART` - The date/time to count from
- `DATETIME_SINCE_APART_TIMEZONE` - Timezone for the date

### Styling

The main view is located at:
- `resources/views/livewire/location-map.blade.php` - Main UI
- `resources/views/components/layouts/app.blade.php` - Layout

Modify Tailwind classes to customize colors, spacing, and design.

## 📱 Usage

Once configured, the application will:

1. Display your current location on an interactive map
2. Update automatically every 5 minutes (or when location changes)
3. Show time elapsed since the configured date
4. Display GPS accuracy and last update time
5. Show a live tracking indicator

## 🔒 Security

- Keep your `.env` file secure and never commit it to Git
- Use HTTPS in production
- Protect the webhook endpoint with a strong token
- Consider adding authentication if deploying publicly

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 💝 Acknowledgments

- Built with love for staying connected
- Powered by the amazing Laravel and Livewire communities
- Maps provided by OpenStreetMap contributors

## 📧 Support

If you have questions or need help, please open an issue on GitHub.

---

Made with ❤️ for those who want to stay connected
