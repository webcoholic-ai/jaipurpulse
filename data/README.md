# JaipurPulse data contracts

Operational data is created at runtime under the private `jaipurpulse-private/` directory, outside the public web root. Do not commit customer records, provider phone numbers, quotations or private evidence.

## Rate observation record
```json
{
  "id": "RATE-unique",
  "created_at": "ISO-8601",
  "service_category": "home-property",
  "service": "interior design",
  "locality": "Mansarovar",
  "unit": "sqft",
  "min_rate_inr": 0,
  "max_rate_inr": 0,
  "currency": "INR",
  "source_type": "written_vendor_quote|published_rate_card|invoice|consumer_report|official_schedule|other",
  "source_name": "Source/provider",
  "source_url": "",
  "observation_date": "YYYY-MM-DD",
  "valid_until": "",
  "includes_gst": "yes|no|unknown",
  "includes_material": "yes|no|partial|unknown",
  "includes_labour": "yes|no|partial|unknown",
  "transport_installation": "included|excluded|partial|unknown",
  "specification": "Exact material/specification/scope",
  "sample_count": 1,
  "validation_status": "pending|verified|rejected",
  "verified_by": "",
  "verified_at": "",
  "confidence": "low|medium|high",
  "notes": ""
}
```

A vendor quotation is evidence of that vendor's offer, not a market average. Do not aggregate unlike specifications, old observations or single quotations into a market rate. Public price ranges require multiple comparable observations and a visible methodology.

## Vendor record
```json
{
  "id": "VEN-unique",
  "created_at": "ISO-8601",
  "business_name": "Business name",
  "category": "home-property",
  "services": "What is provided",
  "localities_served": ["Mansarovar"],
  "address": "",
  "phone": "",
  "website": "",
  "source": "How the business was found",
  "evidence": "Documents, references, site visit, registration or other evidence reviewed",
  "verification_status": "pending|verified|rejected",
  "verified_at": "",
  "verified_by": "",
  "service_capacity": "",
  "response_notes": "",
  "private_notes": ""
}
```

Verification must be evidence-based and time-stamped. Do not imply government certification or quality assurance beyond the evidence recorded.

## Privacy and consent
- Anonymous demand and private contact records remain separate.
- Vendor contact details are private operational data.
- Never send customer details to a vendor solely because a vendor is verified or subscribed.
- Before each provider introduction, record named-provider consent, the exact fields authorised, timestamp, purpose and withdrawal status.
- Never store raw WhatsApp group messages or scraped personal contact lists.
