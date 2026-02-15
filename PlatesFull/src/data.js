// Shared data for chefs, menus, FAQs — single source of truth

/** US states for sign-up address */
export const US_STATES = [
  'Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut',
  'Delaware', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa',
  'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan',
  'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire',
  'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio',
  'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota',
  'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia',
  'Wisconsin', 'Wyoming', 'District of Columbia',
];

/** Countries for sign-up (USA only) */
export const COUNTRIES = ['United States Of America'];

export const CITIES = [
    "Austin",
    "Cedar Park",
    "Dripping Springs",
    "Elgin",
    "Georgetown",
    "Leander",
    "Liberty Hill",
    "Manchaca",
    "Paris",
    "Pflugerville",
    "Round Rock",
    "Dallas Fort Worth",
    "San Antonio",
    "Houston",
    "San Marcos",
    "Seguin",
    "Kingsland",
    "Fredericksburg",
    "Waco",
    "New Braunfels",
    "Round Top",
    "San Diego",
    "Miami",
    "West Palm Beach",
    "New York",
    "Wimberley",
    "Destin",
    "Boerne",
    "Orange County",
    "Charleston",
    "Richmond",
    "Henry",
    "Virginia Beach",
    "Ashburn",
    "Horseshoe Bay",
    "Lago Vista",
    "Temple",
    "Fall River",
    "Boston",
    "Las Vegas",
    "Fort Lauderdale",
    "Salt Lake City",
    "Park City",
    "Morgan",
    "Canyon Lake",
    "RidgeField",
    "Nashville",
    "The Hamptons",
    "Jacksonville",
    "Gaithersburg",
];

export const CUISINES = [
    "American",
    "Chinese",
    "French",
    "Indian",
    "Italian",
    "Japanese",
    "Korean",
    "Mexican",
    "Middle Eastern",
    "Thai",
    "Turkish",
    "European",
    "Spanish",
    "Brazilian",
    "Mediterranean",
    "Moroccan",
    "Dessert",
    "Fusion",
    "Mixologists",
    "Baking",
    "Food Truck",
    "African",
    "Other",
    "Asian",
];

export const CHEFS = [
    {
        id: "1",
        name: "Elena Rossi",
        title: "Private Chef & Caterer",
        headline: "Seasonal Italian & Mediterranean in your home",
        location: "London",
        cuisines: ["Italian", "Mediterranean"],
        minPrice: 120,
        experience: "12+ years",
        bio: "Former restaurant chef bringing fine-dining techniques to your home. I specialise in seasonal, farm-to-table Italian and Mediterranean cuisine. Every menu is tailored to your taste and occasion.",
        image: "https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=600&fit=crop",
        gallery: [
            "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop",
            "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop",
            "https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600&h=400&fit=crop",
        ],
        sampleMenus: [
            "Classic Italian Dinner",
            "Mediterranean Feast",
            "Seasonal Tasting Menu",
        ],
        reviews: [
            {
                author: "Sarah M.",
                rating: 5,
                text: "Elena was incredible. Restaurant quality at home.",
                date: "Jan 2025",
            },
            {
                author: "Tom R.",
                rating: 5,
                text: "Best dinner party we have ever had.",
                date: "Dec 2024",
            },
        ],
    },
    {
        id: "2",
        name: "James Chen",
        title: "Personal Chef",
        headline: "Award-winning Asian fusion & Cantonese",
        location: "Manchester",
        cuisines: ["Asian Fusion", "Cantonese"],
        minPrice: 95,
        experience: "15+ years",
        bio: "Award-winning chef with 15 years in hospitality. I create custom menus for dinner parties and intimate gatherings, blending traditional Cantonese with modern techniques.",
        image: "https://images.unsplash.com/photo-1583394293214-28ded15ee548?w=600&h=600&fit=crop",
        gallery: [
            "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop",
            "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop",
        ],
        sampleMenus: ["Asian Feast", "Dim Sum Experience", "Modern Cantonese"],
        reviews: [
            {
                author: "David K.",
                rating: 5,
                text: "James made our anniversary unforgettable.",
                date: "Jan 2025",
            },
            {
                author: "Emma L.",
                rating: 5,
                text: "The dim sum was out of this world.",
                date: "Nov 2024",
            },
        ],
    },
    {
        id: "3",
        name: "Sophie Laurent",
        title: "Chef & Meal Prep Specialist",
        headline: "French & Modern British — weekly prep or dinner parties",
        location: "Birmingham",
        cuisines: ["French", "Modern British"],
        minPrice: 80,
        experience: "8+ years",
        bio: "Trained in Lyon; now helping busy families eat well with weekly meal prep and one-off dinner parties. French classics and modern British with a focus on quality ingredients.",
        image: "https://images.unsplash.com/photo-1595273670150-bd0c3c392e46?w=600&h=600&fit=crop",
        gallery: [
            "https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600&h=400&fit=crop",
            "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop",
        ],
        sampleMenus: [
            "Weekly Meal Prep",
            "French Bistro Night",
            "Sunday Roast",
        ],
        reviews: [
            {
                author: "Rachel P.",
                rating: 5,
                text: "Weekly prep has changed our weeknights.",
                date: "Jan 2025",
            },
            {
                author: "Mike T.",
                rating: 5,
                text: "Sophie’s French dinner was exceptional.",
                date: "Dec 2024",
            },
        ],
    },
];

export const MENU_EXPERIENCES = [
    {
        id: "meal-prep",
        title: "Weekly Meal Prep",
        description:
            "Chef-prepared meals for the week. Customised to your diet and schedule.",
        startingPrice: 80,
        image: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop",
    },
    {
        id: "private-dinner",
        title: "Private Dinner",
        description:
            "An intimate multi-course dinner in your home. Your menu, your pace.",
        startingPrice: 120,
        image: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop",
    },
    {
        id: "event-catering",
        title: "Event Catering",
        description:
            "From canapés to sit-down dinners. We handle the food so you enjoy the party.",
        startingPrice: 250,
        image: "https://images.unsplash.com/photo-1555244162-803834f70033?w=600&h=400&fit=crop",
    },
    {
        id: "holiday-dining",
        title: "Holiday Dining",
        description:
            "Christmas, New Year, or any celebration. Festive menus made for sharing.",
        startingPrice: 150,
        image: "https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=600&h=400&fit=crop",
    },
];

export const MENU_DETAIL = {
    "meal-prep": {
        title: "Weekly Meal Prep",
        courses: [
            {
                name: "Consultation",
                description:
                    "We discuss your preferences, dietary needs, and schedule.",
            },
            {
                name: "Meal plan",
                description:
                    "5–7 days of meals, typically 2–3 portions per dish.",
            },
            {
                name: "Shopping & prep",
                description:
                    "Chef shops and prepares everything in your kitchen.",
            },
            {
                name: "Storage",
                description: "Meals packed and labelled for easy reheating.",
            },
        ],
        exampleDishes: [
            "Grilled chicken with seasonal veg",
            "Lentil curry",
            "Salmon with herb crust",
            "Grain bowls",
        ],
        dietaryOptions:
            "Vegetarian, vegan, gluten-free, dairy-free, and custom diets supported.",
    },
    "private-dinner": {
        title: "Private Dinner",
        courses: [
            { name: "Starter", description: "Seasonal small plate or soup." },
            { name: "Main", description: "Choice of protein with sides." },
            {
                name: "Dessert",
                description: "Sweet finish — from classic to contemporary.",
            },
        ],
        exampleDishes: [
            "Burrata with heritage tomatoes",
            "Pan-roasted sea bass",
            "Chocolate fondant",
        ],
        dietaryOptions:
            "All dietary requirements accommodated with advance notice.",
    },
    "event-catering": {
        title: "Event Catering",
        courses: [
            {
                name: "Canapés",
                description: "Optional passed or stationary bites.",
            },
            { name: "Starter", description: "Plated or buffet." },
            { name: "Main", description: "Sit-down or serving stations." },
            { name: "Dessert", description: "Dessert table or plated." },
        ],
        exampleDishes: [
            "Smoked salmon blinis",
            "Beef Wellington",
            "Seasonal tart",
            "Cheese board",
        ],
        dietaryOptions:
            "Dietary options available for all guests; we coordinate with you.",
    },
    "holiday-dining": {
        title: "Holiday Dining",
        courses: [
            { name: "Welcome", description: "Festive drinks and nibbles." },
            { name: "Starter", description: "Seasonal first course." },
            {
                name: "Main",
                description: "Traditional centrepiece with all the trimmings.",
            },
            {
                name: "Dessert",
                description: "Christmas pudding, trifle, or alternative.",
            },
        ],
        exampleDishes: [
            "Turkey with all trimmings",
            "Glazed ham",
            "Christmas pudding",
            "Mince pies",
        ],
        dietaryOptions: "Vegetarian and allergy-friendly options available.",
    },
};

export const FAQ_ITEMS = [
    {
        q: "What's included? ",
        a: "For Dinner Parties, pricing includes groceries, cooking, serving, and cleanup. Some chefs may bring additional staff depending on the service. Travel-related charges (if applicable) are discussed upfront. ",
    },
    {
        q: "Can I customize the menu?",
        a: "Absolutely! You can customize the menu and share preferences with the chef during the booking process.",
    },
    {
        q: "What types of events does Platesfull cater to?",
        a: "Our chefs specialize in:In-home dinner parties, Birthday & anniversary celebrations, Brunches, Wine-paired dinners, Holiday gatherings, Corporate & team events, Private cooking classes. ",
    },
    {
        q: "Can I chat with the chef?",
        a: "Yes! You can chat with the chef after booking your event. If you haven’t booked yet, use the “Message Chef” option to ask questions or share event details. ",
    },
    {
        q: "Where is Platesfull available?",
        a: "Platesfull currently serves multiple cities across Texas, San Diego, New York, New Jersey, Ashburn and select other markets. Availability depends on chef coverage in your area. If we don’t have a local chef, some chefs may travel based on availability. ",
    },
    {
        q: "Do I have to tip the chef?",
        a: "Tipping on Platesfull is completely optional. We believe chefs are skilled professionals and should charge what they deserve for their services. Our pricing is designed to be fair and transparent, so tipping is never expected—only appreciated if you feel the experience went above and beyond.",
    },
    {
        q: "How are chef's vetted?",
        a: "Chefs go through a vetting process that may include: • Experience review • Portfolio or menu samples • Background checks (where applicable) • Interview and quality assessment ",
    },
];
