import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { Button } from "@/components/ui/button";
import { Star, Award, Calendar, Clock } from "lucide-react";

const Training = () => {
  const trainers = [
    {
      name: "James Ochieng",
      specialty: "Golf Professional",
      experience: "15 years",
      rating: 4.9,
      image: "https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80",
      bio: "Former national champion with expertise in swing mechanics and course strategy.",
    },
    {
      name: "Sarah Wanjiku",
      specialty: "Tennis Coach",
      experience: "12 years",
      rating: 4.8,
      image: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80",
      bio: "International certified coach specializing in technique refinement and mental game.",
    },
    {
      name: "David Kamau",
      specialty: "Swimming Instructor",
      experience: "10 years",
      rating: 5.0,
      image: "https://images.unsplash.com/photo-1568602471122-7832951cc4c5?w=400&q=80",
      bio: "Olympic-level swimmer and certified aquatics instructor for all ages.",
    },
    {
      name: "Linda Akinyi",
      specialty: "Fitness Trainer",
      experience: "8 years",
      rating: 4.9,
      image: "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&q=80",
      bio: "Certified personal trainer specializing in strength conditioning and wellness.",
    },
  ];

  const packages = [
    {
      title: "Single Session",
      price: "KSh 3,000",
      duration: "1 hour",
      features: ["One-on-one coaching", "Personalized assessment", "Equipment included"],
    },
    {
      title: "5-Session Package",
      price: "KSh 13,500",
      duration: "5 hours total",
      features: [
        "Save 10%",
        "Progress tracking",
        "Video analysis",
        "Training plan included",
      ],
      popular: true,
    },
    {
      title: "10-Session Package",
      price: "KSh 24,000",
      duration: "10 hours total",
      features: [
        "Save 20%",
        "Comprehensive program",
        "Performance metrics",
        "Priority scheduling",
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
              Expert Instruction
            </span>
            <h1 className="text-5xl md:text-6xl font-serif font-bold text-forest-green">
              Training & Coaching
            </h1>
            <p className="text-xl text-muted-foreground leading-relaxed">
              Elevate your game with personalized coaching from our world-class
              professionals. From beginners to advanced athletes, we have the expertise
              to help you reach your goals.
            </p>
          </div>
        </div>
      </section>

      {/* Trainers Section */}
      <section className="py-16 bg-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <h2 className="text-4xl font-serif font-bold text-forest-green mb-4">
              Meet Our Expert Coaches
            </h2>
            <p className="text-muted-foreground">
              Learn from certified professionals with years of experience and a passion
              for excellence.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {trainers.map((trainer, index) => (
              <div
                key={index}
                className="group rounded-2xl overflow-hidden bg-white shadow-lg hover:shadow-2xl luxury-hover"
              >
                <div className="relative h-64 overflow-hidden">
                  <img
                    src={trainer.image}
                    alt={trainer.name}
                    className="w-full h-full object-cover smooth-transition group-hover:scale-110"
                  />
                </div>
                <div className="p-6 space-y-3">
                  <div className="flex items-center justify-between">
                    <h3 className="text-xl font-serif font-bold text-forest-green">
                      {trainer.name}
                    </h3>
                    <div className="flex items-center gap-1">
                      <Star className="text-gold fill-gold" size={16} />
                      <span className="text-sm font-semibold">{trainer.rating}</span>
                    </div>
                  </div>
                  <p className="text-gold font-semibold">{trainer.specialty}</p>
                  <div className="flex items-center gap-2 text-sm text-muted-foreground">
                    <Award size={14} className="text-gold" />
                    <span>{trainer.experience} experience</span>
                  </div>
                  <p className="text-sm text-muted-foreground leading-relaxed">
                    {trainer.bio}
                  </p>
                  <Button
                    variant="outline"
                    className="w-full border-forest-green text-forest-green hover:bg-forest-green hover:text-white rounded-full mt-2"
                  >
                    Book Session
                  </Button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Pricing Section */}
      <section className="py-20 bg-gradient-to-b from-muted/30 to-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <h2 className="text-4xl font-serif font-bold text-forest-green mb-4">
              Training Packages
            </h2>
            <p className="text-muted-foreground">
              Choose the package that best fits your training goals and schedule.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            {packages.map((pkg, index) => (
              <div
                key={index}
                className={`rounded-3xl p-8 space-y-6 smooth-transition ${
                  pkg.popular
                    ? "bg-gradient-to-br from-forest-green to-forest-green-light text-white shadow-2xl scale-105 relative"
                    : "bg-white shadow-lg hover:shadow-xl"
                }`}
              >
                {pkg.popular && (
                  <div className="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span className="bg-gold text-charcoal px-6 py-2 rounded-full text-sm font-bold shadow-lg">
                      Most Popular
                    </span>
                  </div>
                )}

                <div className="space-y-2">
                  <h3
                    className={`text-2xl font-serif font-bold ${
                      pkg.popular ? "text-white" : "text-forest-green"
                    }`}
                  >
                    {pkg.title}
                  </h3>
                  <div
                    className={`flex items-baseline gap-2 ${
                      pkg.popular ? "text-white" : "text-foreground"
                    }`}
                  >
                    <span className="text-4xl font-bold">{pkg.price}</span>
                  </div>
                  <div
                    className={`flex items-center gap-2 ${
                      pkg.popular ? "text-white/80" : "text-muted-foreground"
                    }`}
                  >
                    <Clock size={14} />
                    <span className="text-sm">{pkg.duration}</span>
                  </div>
                </div>

                <ul className="space-y-3">
                  {pkg.features.map((feature, i) => (
                    <li key={i} className="flex items-center gap-2">
                      <div
                        className={`w-1.5 h-1.5 rounded-full ${
                          pkg.popular ? "bg-gold" : "bg-forest-green"
                        }`}
                      />
                      <span
                        className={`text-sm ${
                          pkg.popular ? "text-white/90" : "text-muted-foreground"
                        }`}
                      >
                        {feature}
                      </span>
                    </li>
                  ))}
                </ul>

                <Button
                  className={`w-full rounded-full py-6 font-semibold ${
                    pkg.popular
                      ? "bg-gold hover:bg-gold-light text-charcoal"
                      : "bg-forest-green hover:bg-forest-green-light text-white"
                  }`}
                >
                  Select Package
                </Button>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Booking CTA */}
      <section className="py-20 bg-forest-green">
        <div className="container mx-auto px-6 text-center">
          <div className="max-w-2xl mx-auto space-y-6">
            <Calendar className="w-16 h-16 mx-auto text-gold" />
            <h2 className="text-4xl font-serif font-bold text-white">
              Ready to Begin Your Journey?
            </h2>
            <p className="text-xl text-white/90">
              Book your first session today and experience personalized coaching that
              delivers real results.
            </p>
            <Button
              size="lg"
              className="bg-gold hover:bg-gold-light text-charcoal font-semibold px-8 py-4 rounded-full text-lg shadow-lg hover:scale-105 smooth-transition"
            >
              Book Your Session
            </Button>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Training;
