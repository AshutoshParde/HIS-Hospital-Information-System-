function toggleInfo(schemeId) {
    const infoElement = document.getElementById(schemeId);
    if (infoElement.style.display === 'block') {
        infoElement.style.display = 'none';
    } else {
        infoElement.style.display = 'block';
        infoElement.innerHTML = getSchemeDetails(schemeId);
    }
}

function getSchemeDetails(schemeId) {
    switch (schemeId) {
        case 'mjp':
            return "Mahatma Jyotiba Phule Jan Arogya Yojana provides financial coverage for medical treatment to economically weaker sections.";
        case 'ab':
            return "Ayushman Bharat PMJAY offers health coverage for secondary and tertiary healthcare services for low-income families.";
        case 'nhm':
            return "National Health Mission focuses on accessible and affordable healthcare, especially in rural areas.";
        case 'jsy':
            return "Janani Suraksha Yojana promotes institutional delivery among pregnant women by offering financial assistance.";
        case 'pmay':
            return "Pradhan Mantri Arogya Yojana provides health insurance coverage for families, ensuring access to quality healthcare.";
        default:
            return "No details available.";
    }
}
