# Asyntai AI Chatbot for GLPI

Add an AI chatbot to GLPI. It gives your users instant answers from your own knowledge, around the clock and in their own language, so they can solve common requests before they open a ticket.

This plugin connects GLPI to [Asyntai](https://asyntai.com), an AI chatbot service. You need a free Asyntai account; the plugin lets you create one or sign in from the settings page.

## Features

- AI chatbot on the Self-Service interface, where your users open tickets
- Optional chatbot on the Standard interface for technicians and administrators
- Optional chatbot on the login page
- Answers from your website, documents and FAQ that you add in the Asyntai panel
- Replies in the language of each user
- One-click connection: no code to copy, no API key to paste
- Settings page in 40 languages, in the language of each GLPI user

## Requirements

- GLPI 10.0, 11.0 or 12.0
- A free Asyntai account

## Installation

1. Download the latest release archive.
2. Extract it into the `plugins` folder of GLPI. The folder must be named `asyntai`.
3. In GLPI, go to **Setup > Plugins**, then install and enable **Asyntai AI Chatbot**.
4. Open the plugin settings and press **Get started**.
5. Create a free Asyntai account or sign in. The chatbot is live when the window closes.

## Settings

Go to **Setup > Plugins > Asyntai AI Chatbot** to choose where the chatbot appears:

- Self-Service interface (on by default)
- Standard interface
- Login page

Press **Open Asyntai Panel** to add knowledge, change how the AI answers, change the look of the chatbot and read chat logs.

## Support

- Documentation: https://asyntai.com/documentation/integrations/glpi/
- Email: hello@asyntai.com

## License

GPLv3+. See [LICENSE](LICENSE).
