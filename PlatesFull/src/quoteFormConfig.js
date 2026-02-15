/**
 * Quote Form Configuration
 * ========================
 * Each step is a dictionary in the array. Customize type, label, options, etc.
 *
 * Supported field types:
 *   "select"   — dropdown with `options` array
 *   "input"    — text / number / date / email / tel input (set via `inputType`)
 *   "textarea" — multi-line text
 *   "group"    — renders multiple sub-fields defined in `fields` array
 *
 * Every field has a unique `name` used as the key in the results object.
 */

const QUOTE_STEPS = [
    {
        step: 1,
        title: "Event Type",
        description: "What kind of experience are you looking for?",
        type: "select",
        name: "eventType",
        placeholder: "Select an event type…",
        required: true,
        options: ["Single Service", "Multiple Services"],
    },
    {
        step: 2,
        title: "What's the occasion?",
        description:
            "What are you celebrating or looking forward to? (optional)",
        type: "select",
        name: "occasion",
        placeholder: "Select an occasion…",
        required: true,
        options: [
            "Birthday",
            "Bachelorette / Bachelor Party",
            "Friends Gathering",
            "Romantic Dinner",
            "Corporate Event",
            "Family Reunion",
            "Other",
        ],
    },
    {
        step: 3,
        title: "Where will the event take place?",
        description: "Enter 5 digits of your postcode or your city name.",
        type: "input",
        name: "location",
        inputType: "text",
        placeholder: "Enter five digits of your postcode or your city name",
        required: true,
    },
    {
        step: 4,
        title: "What are you looking for?",
        description: "Tell us more about the experience you want to have.",
        type: "select",
        name: "experienceType",
        placeholder: "Select an experience type…",
        required: true,
        options: ["Personal Chef", "Party Helper"],
    },
    {
        step: 5,
        title: "How many guests will be attending?",
        type: "select",
        name: "guestCount",
        placeholder: "Select number of guests…",
        required: true,
        options: [
            "2 guests ($130+)",
            "3 - 5 guests ($115+)",
            "6 - 10 guests ($100+)",
            "11 - 20 guests ($100+)",
            "20+ guests ($80+)",
        ],
    },
    {
        step: 6,
        title: "Meal Timing",
        description: "When would you like to have your meal?",
        type: "select",
        name: "mealTiming",
        placeholder: "Select meal timing…",
        required: true,
        options: ["Brunch", "Lunch", "Dinner"],
    },
    {
        step: 7,
        title: "What are you craving for",
        description:
            "Any specific cuisines, dishes, or dietary preferences? (optional)",
        type: "select",
        name: "cuisinePreferences",
        placeholder: "Select cuisine preferences…",
        required: true,
        options: [
            "Italian",
            "Mediterranean",
            "Asian",
            "American",
            "French",
            "Japanese",
            "Other",
        ],
    },
    {
        step: 8,
        title: "Preferred Date",
        description: "When would you like the chef to come?",
        type: "calendar",
        name: "eventDate",
        required: true,
    },
    {
        step: 9,
        title: "Any Dietary Restrictions or Allergies?",
        description:
            "Please let us know if you or your guests have any dietary restrictions or allergies. (optional)",
        type: "select",
        name: "dietaryRestrictions",
        placeholder: "Select dietary restrictions…",
        required: true,
        options: [
            "Gluten-Free",
            "Vegan",
            "Vegetarian",
            "Kosher",
            "Halal",
            "No Restrictions",
        ],
    },
    {
        step: 10,
        title: "Choose Your Package",
        description:
            "Select the package that best suits your needs. (optional, but helps us match you with the right chef!)",
        type: "select",
        name: "packageType",
        placeholder: "Select a package…",
        required: true,
        options: [
            "$50 – $75 per person",
            "$75 – $100 per person",
            "$100 – $150 per person",
            "$150+ per person",
        ],
    },
    {
        step: 11,
        title: "Tell us more about your event",
        description: "Any additional details or special requests? (optional)",
        type: "textarea",
        name: "additionalDetails",
        placeholder: "Enter any additional details or special requests here…",
        required: true,
    },
];

/**
 * Build an empty results object from the config so every key exists up front.
 */
export function buildEmptyResults(steps = QUOTE_STEPS) {
    const results = {};
    for (const step of steps) {
        if (step.type === "group") {
            for (const field of step.fields) {
                results[field.name] = "";
            }
        } else {
            results[step.name] = "";
        }
    }
    return results;
}

export default QUOTE_STEPS;
