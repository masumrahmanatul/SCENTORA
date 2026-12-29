// Bottle-size prices are sample values for the front-end demonstration.
let perfumes = [
    {
        id: 1, name: "Khamrah", brand: "Lattafa", family: "Gourmand", gender: "Unisex", season: "Winter",
        top: ["Cinnamon", "Nutmeg", "Bergamot"],
        heart: ["Dates", "Praline", "Tuberose", "Mahonial"],
        base: ["Vanilla", "Tonka Bean", "Amberwood", "Myrrh", "Benzoin", "Akigalawood"],
        size: "100 ml", price: 3250, bottles: [{ size: "50 ml", price: 2100 }, { size: "100 ml", price: 3250 }], d3: 245, d5: 360, d10: 570,
        longevity: "10 or more hours", projection: "Strong", occasion: "Evening", rating: 4.2,
        about: "A sweet, spicy gourmand built on cinnamon, dates and vanilla.",
		image: "images/khamrah.jpg"
    },
    {
        id: 2, name: "Club de Nuit Intense Man EDT", brand: "Armaf", family: "Woody", gender: "Men", season: "Monsoon",
        top: ["Lemon", "Bergamot", "Blackcurrant", "Pineapple", "Apple"],
        heart: ["Rose", "Birch", "Jasmine"],
        base: ["Musk", "Ambergris", "Patchouli", "Vanilla"],
        size: "105 ml", price: 4000, bottles: [{ size: "50 ml", price: 2500 }, { size: "105 ml", price: 4000 }], d3: 250, d5: 360, d10: 595,
        longevity: "8 to 12 hours", projection: "Strong", occasion: "Party", rating: 4.8,
        about: "A bold fruity-woody scent with pineapple, birch and musk.",
		image: "images/cdnim.jpg"
    },
    {
        id: 3, name: "9PM Night Out", brand: "Afnan", family: "Oriental", gender: "Unisex", season: "Monsoon",
        top: ["Dragon Fruit", "Bergamot", "Cognac", "Lavender", "Apple"],
        heart: ["Cardamom", "Mahonial", "Suede", "Toffee", "Cedarwood"],
        base: ["Tonka Bean", "Akigalawood", "Ambrofix", "Patchouli"],
        size: "100 ml", price: 6000, bottles: [{ size: "50 ml", price: 3600 }, { size: "100 ml", price: 6000 }], d3: 405, d5: 590, d10: 1075,
        longevity: "8 to 10 hours", projection: "Strong", occasion: "Party", rating: 4.5,
        about: "A bright, energetic scent with a warm tonka base, made for nights out.",
		image: "images/nightOut.jpg"
    },
    {
        id: 4, name: "Terra", brand: "Rayhaan", family: "Oriental", gender: "Unisex", season: "Winter",
        top: ["Cardamom", "Elemi", "Sichuan Pepper", "Bergamot", "Lemon"],
        heart: ["Patchouli", "Anise", "Cumin", "Coriander", "Saffron", "Geranium", "Absinthe", "Rose", "Orange Blossom"],
        base: ["Frankincense", "Vanilla", "Benzoin", "Amber", "Opoponax", "Oud", "Maltol", "Birch", "Ambergris", "Labdanum", "Musk"],
        size: "100 ml", price: 2450, bottles: [{ size: "50 ml", price: 1650 }, { size: "100 ml", price: 2450 }], d3: 185, d5: 295, d10: 435,
        longevity: "8 to 10 hours", projection: "Strong", occasion: "Evening", rating: 4.0,
        about: "A spicy, resinous oriental with cardamom, frankincense and oud.",
		image: "images/terra.jpg"
    },
    {
        id: 5, name: "Liquid Brun", brand: "French Avenue", family: "Gourmand", gender: "Men", season: "Winter",
        top: ["Cinnamon", "Orange Blossom", "Cardamom", "Bergamot"],
        heart: ["Vanilla", "Elemi"],
        base: ["Praline", "Ambroxan", "Musk", "Guaiac Wood"],
        size: "100 ml", price: 4000, bottles: [{ size: "50 ml", price: 2400 }, { size: "100 ml", price: 4000 }], d3: 275, d5: 475, d10: 705,
        longevity: "8 to 10 hours", projection: "Strong", occasion: "Evening", rating: 4.2,
        about: "A warm, sweet and spicy scent with cinnamon, vanilla and praline.",
		image: "images/liquidBrun.jpg"
    },
    {
        id: 6, name: "Hawas Ice", brand: "Rasasi", family: "Aquatic", gender: "Men", season: "Summer",
        top: ["Apple", "Bergamot", "Lemon", "Star Anise"],
        heart: ["Orange Blossom", "Plum", "Cardamom"],
        base: ["Moss", "Driftwood", "Amber", "Musk"],
        size: "100 ml", price: 3100, bottles: [{ size: "50 ml", price: 1900 }, { size: "100 ml", price: 3100 }], d3: 245, d5: 370, d10: 590,
        longevity: "6 to 8 hours", projection: "Moderate", occasion: "Office", rating: 4.4,
        about: "A cool, fruity-fresh scent with apple, citrus and driftwood.",
		image: "images/ice.jpg"
    },
    {
        id: 7, name: "Island Dreams", brand: "Khadlaj", family: "Citrus", gender: "Unisex", season: "Summer",
        top: ["Bergamot", "Ginger"],
        heart: ["Grapefruit"],
        base: ["Musk", "Ambroxan"],
        size: "100 ml", price: 2900, bottles: [{ size: "50 ml", price: 1750 }, { size: "100 ml", price: 2900 }], d3: 240, d5: 330, d10: 590,
        longevity: "5 to 7 hours", projection: "Light", occasion: "Daily", rating: 4.7,
        about: "A fresh citrus scent with ginger and a clean musk base.",
		image: "images/islandDreams.jpg"
    },
    {
        id: 8, name: "Incense 01", brand: "Swiss Arabian", family: "Woody", gender: "Unisex", season: "Winter",
        top: ["Frankincense", "Juniper", "Rum", "Bergamot"],
        heart: ["Fig", "Lily of the Valley", "Roasted Almond", "Hazelnut"],
        base: ["Sandalwood", "Cedarwood", "Vanilla", "Dark Chocolate", "Moss", "Frankincense"],
        size: "50 ml", price: 6200, bottles: [{ size: "50 ml", price: 6200 }, { size: "100 ml", price: 10800 }], d3: 880, d5: 1320, d10: 2240,
        longevity: "8 to 10 hours", projection: "Moderate", occasion: "Office", rating: 4.0,
        about: "A smoky incense with a sweet side of vanilla and dark chocolate.",
		image: "images/incense01.jpg"
    }
];

let articles = [
    {
        id: 1, category: "New Releases", date: "20 Nov 2026", title: "A warm amber fragrance arrives for winter",
        summary: "A new amber and oud scent joins the winter shelf.",
        body: "<p>Amber and oud are popular choices for cooler weather because their warm, rich character can feel especially comfortable in winter. This sample feature introduces a warm fragrance profile for the season.</p><p>When choosing a winter perfume, consider the strength, the occasion and how much fragrance you prefer. Try a small decant first if you are unsure.</p>"
    },
    {
        id: 2, category: "Trending", date: "18 Nov 2026", title: "Why light scents are trending in humid weather",
        summary: "Fresh citrus and aquatic scents are popular again.",
        body: "<p>Hot and humid weather can make very heavy fragrances feel overwhelming. Fresh citrus, aquatic and light aromatic notes are often comfortable choices for daytime use.</p><p>Apply a moderate amount and store your bottle away from direct sunlight and heat. Personal preference and skin chemistry can affect how a fragrance performs.</p>"
    },
    {
        id: 3, category: "Local", date: "15 Nov 2026", title: "A local perfume house opens in Dhaka",
        summary: "A local brand brings oud-based scents to more shoppers.",
        body: "<p>Local perfume businesses make fragrance shopping more accessible to customers in Bangladesh. A local shop can help buyers explore different scent styles and choose sizes that fit their budget.</p><p>Before buying, check the product details, bottle size and seller information. Sampling a fragrance can also help you decide whether it suits your taste.</p>"
    },
    {
        id: 4, category: "Niche", date: "12 Nov 2026", title: "A beginner guide to niche fragrances",
        summary: "What makes a niche perfume different from a designer one.",
        body: "<p>Niche fragrances are often associated with distinctive compositions and a strong focus on a particular scent idea. They can explore unusual combinations of notes and styles.</p><p>For beginners, it is useful to start by identifying notes you enjoy, testing fragrances on skin and comparing how they develop over time. A decant is a practical way to explore before buying a full bottle.</p>"
    },
    {
        id: 5, category: "Trending", date: "09 Nov 2026", title: "Decants are the easy way to try before you buy",
        summary: "Small sizes let you test a scent for a few weeks.",
        body: "<p>A decant is a smaller portion of a fragrance taken from a larger bottle. It lets you test a perfume over several wears without purchasing the full bottle.</p><p>SCENTORA offers sample decant sizes of 3 ml, 5 ml and 10 ml in this front-end demonstration. Choose a size based on how often you plan to wear the fragrance.</p>"
    },
    {
        id: 6, category: "New Releases", date: "05 Nov 2026", title: "Three new floral scents for the monsoon",
        summary: "Soft florals that stay gentle in the rain.",
        body: "<p>Soft floral fragrances can be a comfortable option for people who prefer a gentle scent. In humid weather, lighter application may help keep the fragrance from feeling too strong.</p><p>Explore the notes, read the product description and try a small decant before choosing a full bottle.</p>"
    },
    {
        id: 7, category: "Local", date: "01 Nov 2026", title: "How to store perfume in a hot climate",
        summary: "Simple tips to keep your bottles fresh for longer.",
        body: "<p>Heat, sunlight and humidity can affect how a perfume is stored. Keep fragrance bottles in a cool, dry place away from direct sunlight, windows and other sources of heat.</p><p>Keep the cap closed after use and store the bottle in its original box when practical. These simple habits help protect your fragrance during everyday storage.</p>"
    }
];