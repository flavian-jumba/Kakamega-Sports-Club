import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import FacilityCard from "@/components/FacilityCard";
import golfImage from "@/assets/hero-golf.jpg";
import tennisImage from "@/assets/facility-tennis.jpg";
import poolImage from "@/assets/facility-pool.jpg";
import clubhouseImage from "@/assets/facility-clubhouse.jpg";
import fitnessImage from "@/assets/facility-fitness.jpg";

const Facilities = () => {
  const facilities = [
    {
      title: "Championship Golf Course",
      description:
        "Our signature 18-hole championship golf course features rolling fairways, strategic bunkers, and immaculate greens. Designed to challenge and inspire golfers of all levels.",
      image: golfImage,
      features: [
        "18-hole championship course",
        "Professional caddy services",
        "Golf academy & lessons",
        "Pro shop with premium equipment",
        "Practice range & putting greens",
      ],
    },
    {
      title: "Tennis Courts",
      description:
        "Six premium tennis courts featuring both indoor and outdoor options with professional-grade surfaces. Perfect for casual play or competitive matches.",
      image: tennisImage,
      features: [
        "6 premium courts (indoor & outdoor)",
        "Professional coaching available",
        "Tournament hosting capabilities",
        "Night play with premium lighting",
        "Pro shop with equipment rental",
      ],
    },
    {
      title: "Swimming Pool",
      description:
        "Olympic-sized swimming pool designed for both recreational swimming and competitive training, complemented by a relaxing leisure pool area.",
      image: poolImage,
      features: [
        "Olympic-sized lap pool",
        "Leisure pool with lounging area",
        "Poolside bar & service",
        "Swimming lessons & aqua fitness",
        "Private cabanas available",
      ],
    },
    {
      title: "Fitness Center",
      description:
        "State-of-the-art fitness facility equipped with the latest cardio and strength training equipment, plus dedicated spaces for classes and personal training.",
      image: fitnessImage,
      features: [
        "Modern equipment & machines",
        "Personal training services",
        "Group fitness classes",
        "Yoga & pilates studio",
        "Sauna & steam rooms",
      ],
    },
    {
      title: "Clubhouse & Restaurant",
      description:
        "Elegant dining destination offering exquisite cuisine in a refined atmosphere with panoramic views. Perfect for casual lunches or special celebrations.",
      image: clubhouseImage,
      features: [
        "Fine dining restaurant",
        "Casual cafe & bistro",
        "Private event spaces",
        "Members-only lounge",
        "Terrace bar with sunset views",
      ],
    },
  ];

  return (
    <div className="min-h-screen">
      <Navbar />
      
      {/* Hero Section */}
      <section className="pt-32 pb-20 bg-gradient-to-b from-muted/30 to-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-3xl mx-auto space-y-6">
            <span className="text-gold font-medium tracking-widest uppercase text-sm">
              World-Class Amenities
            </span>
            <h1 className="text-5xl md:text-6xl font-serif font-bold text-forest-green">
              Our Facilities
            </h1>
            <p className="text-xl text-muted-foreground leading-relaxed">
              Discover premium facilities designed for excellence, where every detail
              reflects our commitment to providing an unparalleled experience.
            </p>
          </div>
        </div>
      </section>

      {/* Facilities Grid */}
      <section className="py-16 bg-white">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {facilities.map((facility, index) => (
              <FacilityCard key={index} {...facility} />
            ))}
          </div>
        </div>
      </section>

      {/* Booking CTA */}
      <section className="py-20 bg-gradient-to-br from-forest-green to-forest-green-light">
        <div className="container mx-auto px-6 text-center">
          <div className="max-w-2xl mx-auto space-y-6">
            <h2 className="text-4xl font-serif font-bold text-white">
              Ready to Get Started?
            </h2>
            <p className="text-xl text-white/90">
              Book your facility or schedule a tour to experience our world-class amenities firsthand.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center pt-4">
              <button className="bg-gold hover:bg-gold-light text-charcoal font-semibold px-8 py-4 rounded-full text-lg shadow-lg hover:scale-105 smooth-transition">
                Book a Facility
              </button>
              <button className="border-2 border-white text-white hover:bg-white/10 backdrop-blur-sm px-8 py-4 rounded-full text-lg font-semibold smooth-transition">
                Schedule Tour
              </button>
            </div>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Facilities;
