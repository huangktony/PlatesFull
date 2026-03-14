import { useState, useEffect } from 'react'
import { fetchHomepageData } from '../lib/api'

/**
 * Fallback data used when the PHP API is unreachable (e.g. local development
 * without a PHP backend running). This mirrors the structure returned by
 * /api/v1/homepage/data.php.
 */
const FALLBACK_DATA = {
    success: true,
    seo: {
        title: 'Platesfull — Book a Personal Chef for Your Next Event',
        description: 'Platesfull offers premium private chef and personal chef services, curated multi-course menus, and personalized dining experiences.',
    },
    banners: [],
    videos: [],
    offers: [],
    chefs: [
        {
            id: 1, uniqueId: 'demo-1', firstName: 'Elena', lastName: 'Rossi',
            lastNameSlug: 'rossi', city: 'Austin', cuisines: ['Italian', 'Mediterranean'],
            cuisinesDisplay: 'Italian, Mediterranean', usp: 'Fine Dining Expert',
            minimumSpend: 120, aboutSummary: 'Former restaurant chef bringing fine-dining techniques to your home.',
            profilePhoto: 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=600&fit=crop',
            bannerPhoto: '', profileUrl: '#', rating: 5, reviewCount: 12,
        },
        {
            id: 2, uniqueId: 'demo-2', firstName: 'James', lastName: 'Chen',
            lastNameSlug: 'chen', city: 'Cedar Park', cuisines: ['Asian Fusion', 'Cantonese'],
            cuisinesDisplay: 'Asian Fusion, Cantonese', usp: 'Award Winning',
            minimumSpend: 95, aboutSummary: 'Award-winning chef with 15 years in hospitality.',
            profilePhoto: 'https://images.unsplash.com/photo-1583394293214-28ded15ee548?w=600&h=600&fit=crop',
            bannerPhoto: '', profileUrl: '#', rating: 5, reviewCount: 8,
        },
        {
            id: 3, uniqueId: 'demo-3', firstName: 'Sophie', lastName: 'Laurent',
            lastNameSlug: 'laurent', city: 'Georgetown', cuisines: ['French', 'Modern American'],
            cuisinesDisplay: 'French, Modern American', usp: 'Meal Prep Specialist',
            minimumSpend: 80, aboutSummary: 'Trained in Lyon; now helping busy families eat well.',
            profilePhoto: 'https://images.unsplash.com/photo-1595273670150-bd0c3c392e46?w=600&h=600&fit=crop',
            bannerPhoto: '', profileUrl: '#', rating: 4.8, reviewCount: 15,
        },
    ],
    stats: [
        { count: '60', label: 'Verified & trained chefs', icon: 'fas fa-user-check' },
        { count: '500', label: 'Households served', icon: 'fas fa-house-user' },
        { count: '3000', label: 'Meals cooked with love', icon: 'fas fa-utensils' },
        { count: '10000', label: 'Guests Served', icon: 'fas fa-users' },
    ],
    cities: [
        { id: 1, name: 'Austin', slug: 'austin' },
        { id: 2, name: 'Cedar Park', slug: 'cedar-park' },
        { id: 3, name: 'Georgetown', slug: 'georgetown' },
    ],
    faqs: [
        { question: "What's included?", answer: "For Dinner Parties, pricing includes groceries, cooking, serving, and cleanup. Some chefs may bring additional staff depending on the service. Travel-related charges (if applicable) are discussed upfront." },
        { question: 'Can I customize the menu?', answer: 'Absolutely! You can customize the menu and share preferences with the chef during the booking process.' },
        { question: 'What types of events does Platesfull cater to?', answer: 'Our chefs specialize in: In-home dinner parties, Birthday & anniversary celebrations, Brunches, Wine-paired dinners, Holiday gatherings, Corporate & team events, Private cooking classes.' },
        { question: 'What if one of my guests has dietary restrictions?', answer: "No problem! Just let the chef know during the booking process, and they will customize the menu to suit your guest's dietary requirements." },
        { question: 'Can I chat with the chef?', answer: "Yes! You can chat with the chef after booking your event. If you haven't booked yet, use the \"Message Chef\" option to ask questions or share event details." },
        { question: 'Where is Platesfull available?', answer: "Platesfull currently serves multiple cities across Texas, San Diego, New York, New Jersey, Ashburn and select other markets." },
        { question: 'Do we have to tip the chef?', answer: "Tipping on Platesfull is completely optional. We believe chefs are skilled professionals and should charge what they deserve." },
        { question: 'How are chefs vetted?', answer: "Chefs go through a vetting process including: Experience review, Portfolio or menu samples, Background checks, Interview and quality assessment." },
    ],
    services: [
        { title: 'Casual Comfort', image: 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=600&h=400&fit=crop', alt: 'Casual comfort dining' },
        { title: 'Elevated Gourmet', image: 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&h=400&fit=crop', alt: 'Elevated gourmet dining' },
        { title: 'Signature Luxury', image: 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=600&h=400&fit=crop', alt: 'Signature luxury dining' },
    ],
    partyHelpers: [
        {
            title: 'Essentials', price: '$120+',
            image: 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=400&fit=crop',
            features: ['Setup dining table & kitchen counter', 'Fill glasses & warm food', 'Welcome guests for first 30 minutes'],
            availability: 'Austin',
        },
        {
            title: 'Premium', price: '$180+',
            image: 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=600&h=400&fit=crop',
            features: ['Includes all Essentials services', 'Counters wiped & dishes cleaned', 'Floors tidy & trash cleared'],
            availability: 'Austin',
        },
        {
            title: 'Signature', price: '$300+',
            image: 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600&h=400&fit=crop',
            features: ['All Premium services included', 'Full post-party cleanup', 'Optional add-ons: grazing tables, decor'],
            availability: 'Austin',
        },
    ],
    experiences: [
        {
            title: 'Magician', tagline: 'Perfect for birthdays & celebrations',
            description: 'Curated magic performances tailored to your guests and occasion.',
            price: '$750', availability: 'Greater Austin Area', comingSoon: false,
            image: 'https://images.unsplash.com/photo-1503095396549-807759245b35?w=600&h=400&fit=crop',
        },
        {
            title: 'Photographers', tagline: 'Picture-Perfect Memories',
            description: 'Professional photography tailored to your event.',
            price: '$175', availability: 'Greater Austin Area', comingSoon: false,
            image: 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=600&h=400&fit=crop',
        },
        {
            title: 'Live Violinist', tagline: 'Elegant & romantic evenings',
            description: 'Sophisticated live violin performances perfect for intimate dinners.',
            price: 'TBD', availability: 'Coming Soon', comingSoon: true,
            image: 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?w=600&h=400&fit=crop',
        },
    ],
    howItWorks: [
        { step: 1, title: 'Submit a free quote', text: 'Share your date, guests, location, cuisine, and budget.', image: 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=400&fit=crop', badge: '' },
        { step: 2, title: 'Receive proposals', text: 'Chefs send menus + pricing for your request.', image: 'https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=600&h=400&fit=crop', badge: '' },
        { step: 3, title: 'Choose your chef', text: 'Pick the menu and chef that fits your vibe.', image: 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=400&fit=crop', badge: '' },
        { step: 4, title: 'Pay & confirm', text: 'Chef sends a payment link. Once paid, your booking is confirmed.', image: 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&h=400&fit=crop', badge: '' },
        { step: 5, title: 'Enjoy your event', text: 'We handle groceries, cooking, serving, and cleaning up.', image: 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&h=400&fit=crop', badge: '' },
    ],
    csrfToken: '',
    domain: 'https://uat3.platesfull.com',
}

/**
 * Hook: useHomepageData
 *
 * Fetches all homepage data from the PHP API in a single call.
 * Falls back to static data if the API is unreachable (local dev without PHP).
 * Returns { data, loading, error, isLive }.
 */
export default function useHomepageData() {
    const [data, setData] = useState(null)
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [isLive, setIsLive] = useState(false)

    useEffect(() => {
        let cancelled = false

        async function load() {
            try {
                const result = await fetchHomepageData()
                if (!cancelled) {
                    setData(result)
                    setIsLive(true)
                    setLoading(false)
                }
            } catch (err) {
                console.warn('[useHomepageData] API unavailable, using fallback data:', err.message)
                if (!cancelled) {
                    // Use fallback data so the homepage renders even without a PHP backend
                    setData(FALLBACK_DATA)
                    setError(err.message)
                    setIsLive(false)
                    setLoading(false)
                }
            }
        }

        load()
        return () => { cancelled = true }
    }, [])

    return { data, loading, error, isLive }
}
