# Actor Information Submission App

A Laravel application that allows users to submit actor information, processes it with OpenAI API, and displays the results.

## Features

- **Form Submission**: Users can submit email and actor description
- **OpenAI Integration**: Automatically extracts structured data from descriptions
- **Validation**: Ensures required fields (first name, last name, address) are present
- **Database Storage**: Saves all extracted information
- **Display Interface**: Shows all submissions in a clean table format

## Setup Instructions

1. **Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

2. **Environment Configuration**:
   - Copy `.env.example` to `.env`
   - Add your OpenAI API key: `OPENAI_API_KEY=your_actual_api_key_here`
   - Configure database settings

3. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

4. **Start the Server**:
   ```bash
   php artisan serve
   ```

## Usage

1. **Access the Application**: Visit `http://localhost:8000`
2. **Submit Actor Information**: 
   - Click "Add New Actor" or visit `/actors/create`
   - Fill in email and actor description
   - The description should include first name, last name, and address
3. **View Submissions**: All submissions are displayed on the main page

## API Requirements

The application requires an OpenAI API key to process actor descriptions. The API extracts:
- First Name (required)
- Last Name (required) 
- Address (required)
- Height (optional)
- Weight (optional)
- Gender (optional)
- Age (optional)

## Error Handling

- **Validation Errors**: Shows field-specific validation messages
- **Missing Required Fields**: Displays "Please add first name, last name, and address to your description."
- **API Errors**: Shows OpenAI API connection or processing errors
- **Duplicate Email**: Prevents duplicate email submissions

## File Structure

- `app/Models/Actor.php` - Actor model with validation rules
- `app/Http/Controllers/ActorController.php` - Main controller with OpenAI integration
- `resources/views/actors/` - Blade templates for forms and display
- `database/migrations/` - Database schema for actors table
- `routes/web.php` - Application routes

## Testing

To test without OpenAI API:
1. Set a dummy API key in `.env`
2. The application will show API errors but form validation will still work
3. For full testing, use a valid OpenAI API key
